<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseTask;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\TaskSubmission;
use App\Support\Learning;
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
        abort_unless($e, 403, 'هالدورة مش مفتوحة لحسابك');
        $e->setRelation('course', Learning::load($course));

        return $e;
    }

    public function show(Request $request, string $slug): View|RedirectResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        $e = $request->user()->enrollments()->where('course_id', $course->id)->latest('id')->first();
        if (! $e || ! $e->isOpen()) {
            $msg = match ($e?->status) {
                'pending' => 'طلبك بهالدورة لسا قيد المراجعة، وبتفتح أول ما توافق الإدارة.',
                'suspended' => 'تسجيلك بهالدورة موقوف حاليًا. تواصل معنا لو عندك سؤال.',
                default => 'لازم تكون مسجّل بالدورة عشان تفتح دروسها.',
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

    /** تسليم مهمة: نص و/أو ملف. بيقدر يعدّل تسليمه لحد ما تنحط العلامة */
    public function submit(Request $request, string $slug, CourseTask $task): JsonResponse
    {
        $e = $this->enrollment($request, $slug);
        abort_unless($task->course_id === $e->course_id, 404);
        abort_unless($e->status === 'active', 422, 'الدورة مكتملة، ما بتقدر تسلّم مهام جديدة');

        $data = $request->validate(['body' => 'nullable|string|max:10000', 'file' => 'nullable|file|max:51200'], ['file.max' => 'حجم الملف أكبر من 50 ميغا']);
        $sub = TaskSubmission::firstOrNew(['enrollment_id' => $e->id, 'course_task_id' => $task->id]);
        abort_if($sub->isGraded(), 422, 'المهمة انصححت، ما بتقدر تعدّل التسليم');
        if (! $task->allow_late && $task->due_date && $task->due_date->endOfDay()->isPast() && ! $sub->exists) {
            abort(422, 'انتهى موعد تسليم هالمهمة');
        }

        $body = trim((string) ($data['body'] ?? ''));
        $file = $request->file('file');
        if ($body === '' && ! $file && ! $sub->file) {
            return response()->json(['message' => 'اكتب إجابتك أو ارفع ملف', 'errors' => ['body' => ['اكتب إجابتك أو ارفع ملف']]], 422);
        }

        if ($file) {
            if ($sub->file) {
                Storage::disk('local')->delete($sub->file);
            }
            $sub->file = $file->store('submissions/'.$task->id, 'local');
            $sub->file_name = $file->getClientOriginalName();
        }
        $sub->body = $body ?: null;
        $sub->submitted_at = now();
        $sub->save();

        $e->forceFill(['last_step' => 't'.$task->id])->save();

        return response()->json(['ok' => true, 'progress' => Learning::sync($e)]);
    }
}
