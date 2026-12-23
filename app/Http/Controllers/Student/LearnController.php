<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseTask;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\TaskSubmission;
use App\Support\Learning;
use App\Support\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** صفحة الدورة للطالب المسجّل (/dashboard/courses/{slug}): أقسام وخطوات زي Udemy، تعليم الخطوات، وتسليم المهام */
class LearnController extends Controller
{
    private function enrollment(Request $request, string $slug): Enrollment
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        $e = $request->user()->enrollments()->where('course_id', $course->id)->whereIn('status', Enrollment::OPEN)->latest('id')->first();
        abort_unless($e, 403, __('هالدورة مش مفتوحة لحسابك'));
        $e->setRelation('course', Learning::load($course));

        return $e;
    }

    public function show(Request $request, string $slug): View|RedirectResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        $e = $request->user()->enrollments()->where('course_id', $course->id)->latest('id')->first();
        if (! $e || ! $e->isOpen()) {
            $msg = match ($e?->status) {
                'pending' => __('طلبك بهالدورة لسا قيد المراجعة، وبتفتح أول ما توافق الإدارة.'),
                'suspended' => __('تسجيلك بهالدورة موقوف حاليًا. تواصل معنا لو عندك سؤال.'),
                default => __('لازم تكون مسجّل بالدورة عشان تفتح دروسها.'),
            };

            return redirect()->route('dashboard')->with('notice', $msg);
        }
        $e->setRelation('course', Learning::load($course));

        $outline = Learning::outline($course);
        $keys = collect($outline)->flatMap(fn ($s) => array_column($s['steps'], 'key'))->all();
        $done = array_values(array_intersect(Learning::doneKeys($e), $keys));
        $subs = $e->submissions()->get()->keyBy('course_task_id');

        return view('pages.student.learn', [
            'course' => $course, 'enrollment' => $e, 'outline' => $outline, 'keys' => $keys, 'done' => $done, 'subs' => $subs,
            'start' => Learning::nextKey($e, $keys, $done),
            'percent' => $keys ? (int) floor(count($done) / count($keys) * 100) : 0,
        ]);
    }

    /** فتح خطوة (بنحفظها كآخر خطوة) أو تعليم درس كمكتمل / مش مكتمل */
    public function step(Request $request, string $slug, string $key): JsonResponse
    {
        $e = $this->enrollment($request, $slug);
        abort_unless(in_array($key, Learning::keys($e->course), true), 404);
        $e->forceFill(['last_step' => $key])->save();

        if ($request->has('done') && str_starts_with($key, 'l')) {
            $lessonId = (int) substr($key, 1);
            if ($request->boolean('done')) {
                LessonProgress::updateOrCreate(['enrollment_id' => $e->id, 'lesson_id' => $lessonId], ['completed_at' => now()]);
            } else {
                LessonProgress::where('enrollment_id', $e->id)->where('lesson_id', $lessonId)->delete();
            }
        }

        $percent = Learning::sync($e);

        return response()->json(['ok' => true, 'progress' => $percent, 'done' => array_values(array_intersect(Learning::doneKeys($e), Learning::keys($e->course)))]);
    }

    /** بدء اختبار: بنسجّل وقت البداية عشان المؤقت، والأسئلة بتظهر بعدها */
    public function start(Request $request, string $slug, CourseTask $task): JsonResponse
    {
        $e = $this->enrollment($request, $slug);
        abort_unless($task->course_id === $e->course_id && $task->isQuiz(), 404);
        abort_unless($e->status === 'active', 422, __('الدورة مكتملة، ما بتقدر تبدأ اختبارات جديدة'));
        $sub = TaskSubmission::firstOrNew(['enrollment_id' => $e->id, 'course_task_id' => $task->id]);
        abort_if($sub->submitted_at !== null, 422, __('سلّمت هالاختبار من قبل'));
        if (! $task->allow_late && $task->due_date && $task->due_date->endOfDay()->isPast()) {
            abort(422, __('انتهى موعد هالاختبار'));
        }
        if (! $sub->started_at) {
            $sub->started_at = now();
            $sub->save();
        }

        return response()->json(['ok' => true]);
    }

    /**
     * تسليم مهمة حسب نوعها: ملف، فيديو (ملف أو رابط)، إجابة مكتوبة، رابط، أو إجابات اختبار.
     * المهام العادية بيقدر يعدّلها لحد ما تنحط العلامة، والاختبار بينسلّم مرة وحدة وبيتصحح تلقائيًا.
     */
    public function submit(Request $request, string $slug, CourseTask $task): JsonResponse
    {
        $e = $this->enrollment($request, $slug);
        abort_unless($task->course_id === $e->course_id, 404);
        abort_unless($e->status === 'active', 422, __('الدورة مكتملة، ما بتقدر تسلّم مهام جديدة'));

        $sub = TaskSubmission::firstOrNew(['enrollment_id' => $e->id, 'course_task_id' => $task->id]);
        abort_if($sub->isGraded(), 422, __('المهمة انصححت، ما بتقدر تعدّل التسليم'));
        if (! $task->allow_late && $task->due_date && $task->due_date->endOfDay()->isPast() && ! $sub->submitted_at && ! ($task->isQuiz() && $sub->started_at)) {
            abort(422, __('انتهى موعد تسليم هالمهمة'));
        }

        if ($task->isQuiz()) {
            abort_if($sub->submitted_at !== null, 422, __('سلّمت هالاختبار من قبل'));
            abort_unless($sub->started_at, 422, __('ابدأ الاختبار أول'));
            $answers = collect((array) $request->input('a', []))->only($task->questions->pluck('id')->map(fn ($id) => (string) $id)->all())
                ->map(fn ($v) => is_array($v) ? array_values(array_map('strval', $v)) : mb_substr((string) $v, 0, 3000))->all();
            [$score, $manual] = Quiz::grade($task, $answers);
            $sub->forceFill(['answers' => $answers, 'auto_score' => $score, 'submitted_at' => now()]);
            if (! $manual) {
                $sub->forceFill(['grade' => min($score, $task->max_grade), 'graded_at' => now()]); // كله تلقائي: العلامة بتطلع فورًا
            }
            $sub->save();
            $e->forceFill(['last_step' => 't'.$task->id])->save();

            return response()->json(['ok' => true, 'progress' => Learning::sync($e), 'score' => $score, 'max' => $task->max_grade, 'manual' => $manual]);
        }

        $kind = $task->kind();
        $rules = ['body' => 'nullable|string|max:10000', 'link' => 'nullable|url|max:500',
            'file' => ['nullable', 'file', $kind === 'video' ? 'max:204800' : 'max:51200']];
        if ($kind === 'video') {
            // فيديو حسب نوعه الفعلي أو امتداده (بعض فيديوهات الجوال بتطلع بنوع عام)
            $rules['file'][] = function ($attr, $f, $fail) {
                $ext = strtolower($f->getClientOriginalExtension());
                if (! str_starts_with((string) $f->getMimeType(), 'video/') && ! in_array($ext, ['mp4', 'mov', 'm4v', 'webm', 'mkv', '3gp', 'avi', 'ogv'], true)) {
                    $fail(__('ارفع ملف فيديو (MP4 أو MOV أو غيره)'));
                }
            };
        }
        $data = $request->validate($rules, ['file.max' => $kind === 'video' ? __('حجم الفيديو أكبر من 200 ميغا') : __('حجم الملف أكبر من 50 ميغا'),
            'link.url' => __('اكتب رابط صحيح يبدأ بـ https://')]);

        $body = trim((string) ($data['body'] ?? ''));
        $link = trim((string) ($data['link'] ?? ''));
        $file = $request->file('file');
        $hasFile = $file || $sub->file;
        $need = match ($kind) {
            'text' => $body === '' ? ['body', __('اكتب إجابتك')] : null,
            'link' => $link === '' ? ['link', __('حط الرابط')] : null,
            'video' => ! $hasFile && $link === '' ? ['file', __('ارفع الفيديو أو حط رابطه')] : null,
            default => ! $hasFile ? ['file', __('ارفع الملف')] : null,
        };
        if ($need) {
            return response()->json(['message' => $need[1], 'errors' => [$need[0] => [$need[1]]]], 422);
        }

        if ($file) {
            if ($sub->file) {
                Storage::disk('local')->delete($sub->file);
            }
            $sub->file = $file->store('submissions/'.$task->id, 'local');
            $sub->file_name = $file->getClientOriginalName();
        }
        $sub->body = $body ?: null;
        $sub->link = $link ?: null;
        $sub->submitted_at = now();
        $sub->save();

        $e->forceFill(['last_step' => 't'.$task->id])->save();

        return response()->json(['ok' => true, 'progress' => Learning::sync($e)]);
    }
}
