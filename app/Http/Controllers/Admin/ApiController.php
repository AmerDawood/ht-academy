<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseFile;
use App\Models\CourseModule;
use App\Models\CourseTask;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\SiteSetting;
use App\Models\TaskSubmission;
use App\Models\Trainer;
use App\Support\AdminData;
use App\Support\Learning;
use App\Support\Media\ChunkedUpload;
use App\Support\Media\LessonMedia;
use App\Support\Quiz;
use App\Support\SiteContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * كل تعديلات لوحة الإدارة (/admin/api/...). كل طلب بيرجع بيانات اللوحة كاملة بعد التعديل (AdminData::boot)
 * عشان الواجهة تتحدث مباشرة.
 */
class ApiController extends Controller
{
    private const STATUSES = 'in:published,draft,closed';

    protected function ok(Request $request, array $extra = []): JsonResponse
    {
        return response()->json(AdminData::boot($request->user('admin')) + $extra);
    }

    private function store(?UploadedFile $file, string $dir): ?string
    {
        return $file ? $file->store('uploads/'.$dir, 'public') : null;
    }

    /** صاحب الرفع على قطع (ما حدا بيقدر يكمّل أو يستعمل رفع حساب ثاني) */
    protected function uploader(Request $request): string
    {
        return 'admin:'.$request->user('admin')?->id;
    }

    /**
     * قطعة من ملف كبير (فيديو الدرس لحد 1 جيجا). المتصفح بيبعث القطع بالترتيب، ولما تكمل بيرجع token
     * بينبعت مع فورم الدرس باسم upload. لو offset مش مطابق (انقطع النت مثلًا) بيرجع 409 مع اللي وصل.
     */
    public function uploadChunk(Request $request): JsonResponse
    {
        $max = ChunkedUpload::maxBytes();
        $d = $request->validate([
            'id' => ['required', 'string', ChunkedUpload::idRule()], 'offset' => 'required|integer|min:0',
            'size' => 'required|integer|min:1|max:'.$max, 'name' => 'required|string|max:255', 'chunk' => 'required|file',
        ], ['size.max' => __('حجم الملف أكبر من :n ميغا.', ['n' => intdiv($max, 1048576)])]);
        $r = ChunkedUpload::receive($d, $request->file('chunk'), $this->uploader($request));

        return response()->json($r, isset($r['mismatch']) ? 409 : 200);
    }

    protected function course(string $slug): Course
    {
        return Course::where('slug', $slug)->firstOrFail();
    }

    private function trainerId(?string $t): ?int
    {
        return $t && preg_match('/^t(\d+)$/', $t, $m) ? (Trainer::find($m[1])?->id) : null;
    }

    protected function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $text))));
    }

    /* ---------- الدورات ---------- */

    public function courseStore(Request $request): JsonResponse
    {
        $d = $request->validate(['t' => 'required|string|max:190', 'en' => 'nullable|string|max:190', 'cat' => 'nullable|string', 'tr' => 'nullable|string',
            'price' => 'nullable|integer|min:0', 'hours' => 'nullable|integer|min:0', 'lvl' => 'nullable|string|max:20', 'mode' => 'nullable|string|max:20']);
        $base = Str::slug($d['en'] ?? '') ?: 'course-'.(Course::max('id') + 1);
        $slug = $base;
        for ($i = 2; Course::where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }
        Course::create([
            'slug' => $slug, 'title' => $d['t'], 'title_en' => $d['en'] ?? null, 'category_id' => Category::where('slug', $d['cat'] ?? '')->value('id'),
            'trainer_id' => $this->trainerId($d['tr'] ?? null), 'price' => $d['price'] ?? 0, 'hours' => $d['hours'] ?? 0,
            'level' => $d['lvl'] ?? 'مبتدئ', 'mode' => $d['mode'] ?? 'حضوري', 'status' => 'draft', 'image' => '04', 'sort' => Course::max('sort') + 1,
        ]);

        return $this->ok($request, ['created' => $slug]);
    }

    public function courseUpdate(Request $request, string $slug): JsonResponse
    {
        $c = $this->course($slug);
        $d = $request->validate(['t' => 'sometimes|required|string|max:190', 'en' => 'nullable|string|max:190', 'cat' => 'nullable|string', 'tr' => 'nullable|string',
            'lvl' => 'sometimes|string|max:20', 'mode' => 'sometimes|string|max:20', 'hours' => 'sometimes|integer|min:0', 'weeks' => 'sometimes|integer|min:1',
            'price' => 'sometimes|integer|min:0', 'd' => 'nullable|string', 'learn' => 'nullable|string', 'who' => 'nullable|string', 'req' => 'nullable|string',
            'st' => 'sometimes|'.self::STATUSES, 'hot' => 'sometimes|boolean']);
        $map = ['t' => 'title', 'en' => 'title_en', 'lvl' => 'level', 'mode' => 'mode', 'hours' => 'hours', 'weeks' => 'weeks', 'price' => 'price', 'd' => 'description', 'req' => 'requirements', 'st' => 'status'];
        foreach ($map as $k => $col) {
            if (array_key_exists($k, $d)) {
                $c->{$col} = $d[$k];
            }
        }
        if (array_key_exists('cat', $d)) {
            $c->category_id = Category::where('slug', $d['cat'])->value('id');
        }
        if (array_key_exists('tr', $d)) {
            $c->trainer_id = $this->trainerId($d['tr']);
        }
        if (array_key_exists('learn', $d)) {
            $c->learn = $this->lines($d['learn']);
        }
        if (array_key_exists('who', $d)) {
            $c->audience = $this->lines($d['who']);
        }
        if (array_key_exists('hot', $d)) {
            $c->featured_rank = $d['hot'] ? ($c->featured_rank ?? (int) Course::max('featured_rank') + 1) : null;
        }
        $c->save();

        return $this->ok($request);
    }

    public function courseImage(Request $request, string $slug): JsonResponse
    {
        $request->validate(['file' => 'required|image|max:5120']);
        $c = $this->course($slug);
        $old = $c->image;
        $c->update(['image' => $this->store($request->file('file'), 'courses')]);
        if (str_starts_with($old, 'uploads/')) {
            Storage::disk('public')->delete($old);
        }

        return $this->ok($request);
    }

    /** حذف الصورة المرفوعة: الدورة بترجع للصورة الافتراضية */
    public function courseImageReset(Request $request, string $slug): JsonResponse
    {
        $c = $this->course($slug);
        if (str_starts_with((string) $c->image, 'uploads/')) {
            Storage::disk('public')->delete($c->image);
        }
        $c->update(['image' => '04']);

        return $this->ok($request);
    }

    public function courseDuplicate(Request $request, string $slug): JsonResponse
    {
        $c = $this->course($slug)->load('modules.lessons', 'tasks.questions');
        DB::transaction(function () use ($c) {
            $copy = $c->replicate(['featured_rank']);
            $copy->slug = $c->slug.'-copy-'.Str::lower(Str::random(4));
            $copy->title = $c->title.' (نسخة)';
            $copy->status = 'draft';
            $copy->save();
            $map = $lmap = [];
            foreach ($c->modules as $m) {
                $nm = $copy->modules()->create(['title' => $m->title, 'sort' => $m->sort]);
                $map[$m->id] = $nm->id;
                foreach ($m->lessons as $l) {
                    $lmap[$l->id] = $nm->lessons()->create($l->only(['title', 'type', 'duration', 'starts_at', 'location', 'video_url', 'description', 'attachment', 'is_free', 'sort']))->id;
                }
            }
            foreach ($c->tasks as $t) {
                $nt = $copy->tasks()->create($t->only(['title', 'instructions', 'due_date', 'max_grade', 'submission_type', 'allow_late', 'time_limit', 'show_answers', 'attachment', 'sort'])
                    + ['course_module_id' => $map[$t->course_module_id] ?? null, 'lesson_id' => $lmap[$t->lesson_id] ?? null]);
                foreach ($t->questions as $q) {
                    $nt->questions()->create($q->only(['sort', 'type', 'text', 'options', 'correct', 'points']));
                }
            }
        });

        return $this->ok($request);
    }

    public function courseDestroy(Request $request, string $slug): JsonResponse
    {
        $c = $this->course($slug);
        foreach ($c->files as $f) {
            Storage::disk('public')->delete($f->path);
        }
        $c->delete();

        return $this->ok($request);
    }

    /* ---------- الوحدات والدروس ---------- */

    public function moduleStore(Request $request, string $slug): JsonResponse
    {
        $c = $this->course($slug);
        $title = $request->validate(['t' => 'required|string|max:190'])['t'];
        $c->modules()->create(['title' => $title, 'sort' => (int) $c->modules()->max('sort') + 1]);

        return $this->ok($request);
    }

    public function moduleUpdate(Request $request, CourseModule $module): JsonResponse
    {
        $module->update(['title' => $request->validate(['t' => 'required|string|max:190'])['t']]);

        return $this->ok($request);
    }

    public function moduleDestroy(Request $request, CourseModule $module): JsonResponse
    {
        $course = $module->course;
        $module->delete();
        Learning::syncCourse($course);

        return $this->ok($request);
    }

    public function moduleOrder(Request $request, string $slug): JsonResponse
    {
        $c = $this->course($slug);
        foreach ($request->validate(['ids' => 'required|array', 'ids.*' => 'integer'])['ids'] as $i => $id) {
            $c->modules()->whereKey($id)->update(['sort' => $i]);
        }

        return $this->ok($request);
    }

    /**
     * حقول الدرس حسب نوعه. الحقول اللي ما بتخص النوع بتنمسح، عشان ما يضل رابط فيديو قديم على درس صار مكتوب مثلًا.
     * video: رابط أو ملف فيديو، text: نص الدرس، live: موعد ومكان و/أو رابط، quiz: رابط الاختبار، file: ملف للتحميل.
     */
    private function lessonData(Request $request, ?Lesson $lesson = null): array
    {
        $type = (string) $request->input('ty');
        // الملف يا بيوصل مع الفورم (file)، يا انرفع قبل على قطع (upload = token من uploadChunk)
        $up = ChunkedUpload::complete($request->input('upload'), $this->uploader($request));
        $hasFile = $request->hasFile('file') || $up || ($lesson?->attachment && ! $request->boolean('rmfile'));
        $isVideo = $type === 'video';
        $maxMb = (int) config($isVideo ? 'uploads.lesson_video_mb' : 'uploads.lesson_file_mb');
        if ($request->filled('upload') && ! $up) {
            throw ValidationException::withMessages(['file' => __('الملف ما وصل كامل، ارفعه مرة ثانية.')]);
        }
        $d = $request->validate([
            't' => 'required|string|max:190', 'ty' => 'required|in:video,text,live,quiz,file', 'du' => 'nullable|string|max:40',
            'url' => ['nullable', 'url', 'max:500', Rule::requiredIf($type === 'quiz' || ($type === 'video' && ! $hasFile))],
            'd' => [Rule::requiredIf($type === 'text'), 'nullable', 'string'],
            'at' => 'nullable|date', 'loc' => 'nullable|string|max:190',
            'free' => 'nullable', 'rmfile' => 'nullable',
            'file' => [Rule::requiredIf($type === 'file' && ! $hasFile), 'nullable', 'file', 'max:'.($maxMb * 1024)], 'upload' => 'nullable|string',
        ], [
            'url.required' => $type === 'quiz' ? __('حط رابط الاختبار.') : __('حط رابط الفيديو أو ارفع ملف الفيديو.'),
            'd.required' => __('اكتب نص الدرس.'),
            'file.required' => __('ارفع الملف اللي بدك الطلاب يحمّلوه.'),
        ]);
        $uses = [
            'video' => ['du', 'url', 'd', 'file', 'free'], 'text' => ['du', 'd', 'file', 'free'],
            'live' => ['du', 'at', 'loc', 'url', 'd', 'file'], 'quiz' => ['du', 'url', 'd'], 'file' => ['d', 'file', 'free'],
        ][$type];
        $on = fn (string $k) => in_array($k, $uses, true);

        $data = [
            'title' => $d['t'], 'type' => $type,
            'duration' => $on('du') ? ($d['du'] ?? null) : null,
            'starts_at' => $on('at') && ! empty($d['at']) ? $d['at'] : null,
            'location' => $on('loc') ? ($d['loc'] ?? null) : null,
            'video_url' => $on('url') ? ($d['url'] ?? null) : null,
            'description' => $d['d'] ?? null,
            'is_free' => $on('free') && $request->boolean('free'),
        ];
        if (! $on('file') || $request->boolean('rmfile')) {
            $data['attachment'] = null;
        }
        if ($on('file') && ($up || $request->hasFile('file'))) {
            $file = $request->file('file');
            $src = $up ?? ['path' => $file->getRealPath(), 'name' => $file->getClientOriginalName(), 'size' => $file->getSize(), 'mime' => (string) $file->getMimeType()];
            if ($src['size'] > $maxMb * 1048576) {
                throw ValidationException::withMessages(['file' => __('حجم الملف أكبر من :n ميغا.', ['n' => $maxMb])]);
            }
            $ext = ChunkedUpload::extension($src['name'], $src['mime'], $isVideo);
            if (! $ext) {
                throw ValidationException::withMessages(['file' => __('صيغة الفيديو لازم تكون MP4 أو MOV أو WebM.')]);
            }
            $data['attachment'] = app(LessonMedia::class)->put($src['path'], $ext);
            if ($up) {
                ChunkedUpload::forget($up['token']);
            }
        }

        return $data;
    }

    /** بيمسح ملف الدرس القديم من التخزين لما ما يضل أي درس مستعمله (نسخ الدورة بتشارك نفس الملف) */
    private function dropLessonFile(?string $ref): void
    {
        if ($ref && ! Lesson::where('attachment', $ref)->exists()) {
            app(LessonMedia::class)->delete($ref);
        }
    }

    public function lessonStore(Request $request, CourseModule $module): JsonResponse
    {
        $module->lessons()->create($this->lessonData($request) + ['sort' => $module->nextSort()]);
        Learning::syncCourse($module->course);

        return $this->ok($request);
    }

    public function lessonUpdate(Request $request, Lesson $lesson): JsonResponse
    {
        $data = $this->lessonData($request, $lesson);
        $to = (int) $request->input('m');
        if ($to && $to !== $lesson->course_module_id && CourseModule::whereKey($to)->where('course_id', $lesson->module->course_id)->exists()) {
            $data['course_module_id'] = $to;
            $data['sort'] = CourseModule::find($to)->nextSort();
        }
        $old = $lesson->attachment;
        $lesson->update($data);
        if ($old !== $lesson->attachment) {
            $this->dropLessonFile($old);
        }

        return $this->ok($request);
    }

    public function lessonDestroy(Request $request, Lesson $lesson): JsonResponse
    {
        $course = $lesson->module?->course;
        $old = $lesson->attachment;
        $lesson->delete();
        $this->dropLessonFile($old);
        Learning::syncCourse($course);

        return $this->ok($request);
    }

    /** ترتيب خطوات الوحدة: الدروس (l5 أو 5) والمهام (t3) مع بعض */
    public function lessonOrder(Request $request, CourseModule $module): JsonResponse
    {
        foreach ($request->validate(['ids' => 'required|array', 'ids.*' => ['required', 'regex:/^[lt]?\d+$/']])['ids'] as $i => $id) {
            $id = (string) $id;
            if ($id[0] === 't') {
                $module->tasks()->whereKey((int) substr($id, 1))->update(['sort' => $i]);
            } else {
                $module->lessons()->whereKey((int) ltrim($id, 'l'))->update(['sort' => $i]);
            }
        }

        return $this->ok($request);
    }

    /* ---------- المهام والملفات ---------- */

    private function taskData(Request $request): array
    {
        $d = $request->validate(['t' => 'required|string|max:190', 'd' => 'nullable|string', 'due' => 'nullable|date', 'grade' => 'nullable|integer|min:0|max:1000',
            'how' => 'nullable|in:'.implode(',', array_keys(CourseTask::KINDS)), 'late' => 'nullable', 'file' => 'nullable|file|max:204800', 'm' => 'nullable|integer',
            'pos' => 'nullable|string|max:20', 'tl' => 'nullable|integer|min:0|max:600', 'sa' => 'nullable', 'qs' => 'nullable|string', 'rmfile' => 'nullable']);
        $kind = $d['how'] ?? 'file';

        return ['title' => $d['t'], 'instructions' => $d['d'] ?? null, 'due_date' => $d['due'] ?? null, 'max_grade' => $d['grade'] ?? 10,
            'submission_type' => $kind, 'allow_late' => $request->boolean('late'),
            'time_limit' => $kind === 'quiz' && ! empty($d['tl']) ? (int) $d['tl'] : null,
            'show_answers' => $kind === 'quiz' ? $request->boolean('sa') : true];
    }

    /**
     * مكان المهمة بخطوات الدورة: pos = "l12" بعد الدرس 12، "m3" آخر الوحدة 3، فاضي = قسم «مهام الدورة».
     * (m لحاله مقبول كمان للطلبات القديمة). بيرجع [الوحدة، الدرس].
     */
    private function taskPlace(Request $request, int $courseId): array
    {
        $pos = (string) $request->input('pos', $request->filled('m') ? 'm'.(int) $request->input('m') : '');
        if (preg_match('/^l(\d+)$/', $pos, $x)) {
            $lesson = Lesson::with('module')->find($x[1]);
            if ($lesson && $lesson->module?->course_id === $courseId) {
                return [$lesson->module, $lesson];
            }
        }
        if (preg_match('/^m(\d+)$/', $pos, $x)) {
            return [CourseModule::whereKey($x[1])->where('course_id', $courseId)->first(), null];
        }

        return [null, null];
    }

    /** بيحط المهمة بمكانها: بعد الدرس مباشرة (وبيزيح اللي بعده)، آخر الوحدة، أو آخر قسم «مهام الدورة» */
    private function placeTask(CourseTask $task, ?CourseModule $module, ?Lesson $lesson): void
    {
        if ($lesson) {
            $after = $lesson->sort;
            $module->lessons()->where('sort', '>', $after)->increment('sort');
            CourseTask::where('course_module_id', $module->id)->whereKeyNot($task->id)->where('sort', '>', $after)->increment('sort');
            $task->forceFill(['course_module_id' => $module->id, 'lesson_id' => $lesson->id, 'sort' => $after + 1])->save();

            return;
        }
        $task->forceFill(['course_module_id' => $module?->id, 'lesson_id' => null,
            'sort' => $module ? $module->nextSort() : (int) CourseTask::where('course_id', $task->course_id)->whereNull('course_module_id')->whereKeyNot($task->id)->max('sort') + 1])->save();
    }

    public function taskStore(Request $request, string $slug): JsonResponse
    {
        $c = $this->course($slug);
        $data = $this->taskData($request);
        [$module, $lesson] = $this->taskPlace($request, $c->id);
        DB::transaction(function () use ($c, $data, $request, $module, $lesson) {
            $task = $c->tasks()->create($data + ['attachment' => $this->store($request->file('file'), 'tasks')]);
            if ($task->isQuiz()) {
                $task->update(['max_grade' => Quiz::save($task, $request->input('qs'))]);
            }
            $this->placeTask($task, $module, $lesson);
        });
        Learning::syncCourse($c);

        return $this->ok($request);
    }

    public function taskUpdate(Request $request, CourseTask $task): JsonResponse
    {
        $data = $this->taskData($request);
        if (! $request->filled('due')) {
            unset($data['due_date']); // ما انختار تاريخ جديد: بنخلي القديم
        }
        if ($request->boolean('rmfile')) {
            $data['attachment'] = null;
        }
        if ($file = $request->file('file')) {
            $data['attachment'] = $this->store($file, 'tasks');
        }
        DB::transaction(function () use ($task, $data, $request) {
            $task->update($data);
            if ($task->isQuiz()) {
                $task->update(['max_grade' => Quiz::save($task, $request->input('qs'))]);
            } else {
                $task->questions()->delete();
            }
            if ($request->has('pos') || $request->has('m')) {
                [$module, $lesson] = $this->taskPlace($request, $task->course_id);
                if ($module?->id !== $task->course_module_id || $lesson?->id !== $task->lesson_id) {
                    $this->placeTask($task, $module, $lesson);
                }
            }
        });
        Learning::syncCourse($task->course);

        return $this->ok($request);
    }

    public function taskDestroy(Request $request, CourseTask $task): JsonResponse
    {
        $course = $task->course;
        foreach ($task->submissions()->whereNotNull('file')->pluck('file') as $f) {
            Storage::disk('local')->delete($f);
        }
        $task->delete();
        Learning::syncCourse($course);

        return $this->ok($request);
    }

    public function fileStore(Request $request, string $slug): JsonResponse
    {
        $request->validate(['files' => 'required|array', 'files.*' => 'file|max:204800']);
        $c = $this->course($slug);
        foreach ($request->file('files') as $file) {
            $c->files()->create([
                'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 'path' => $this->store($file, 'files'),
                'ext' => Str::lower(Str::limit($file->getClientOriginalExtension() ?: 'file', 8, '')), 'size' => $file->getSize(),
            ]);
        }

        return $this->ok($request);
    }

    public function fileDestroy(Request $request, CourseFile $file): JsonResponse
    {
        Storage::disk('public')->delete($file->path);
        $file->delete();

        return $this->ok($request);
    }

    /* ---------- التصنيفات والمدرّبون ---------- */

    public function categorySave(Request $request, ?Category $category = null): JsonResponse
    {
        $d = $request->validate(['t' => 'required|string|max:120', 'd' => 'nullable|string|max:190', 'ic' => 'nullable|string|max:30', 'c' => 'nullable|string|max:20']);
        $category ??= new Category(['slug' => 'cat-'.Str::lower(Str::random(6)), 'sort' => Category::max('sort') + 1]);
        $category->fill(['name' => $d['t'], 'description' => $d['d'] ?? null, 'icon' => $d['ic'] ?? 'grid', 'color' => $d['c'] ?? '#038d99'])->save();

        return $this->ok($request);
    }

    public function categoryDestroy(Request $request, Category $category): JsonResponse
    {
        $category->delete();

        return $this->ok($request);
    }

    /** إضافة/تعديل مدرّب. لما ينضاف إيميل جديد بنبعتله رابط يعيّن منه كلمة السر ويدخل */
    public function trainerSave(Request $request, ?Trainer $trainer = null): JsonResponse
    {
        $d = $request->validate([
            'n' => 'required|string|max:120',
            'e' => [$trainer ? 'nullable' : 'required', 'email', 'max:190', Rule::unique('trainers', 'email')->ignore($trainer?->id)],
            'r' => 'nullable|string|max:120', 'b' => 'nullable|string', 'img' => 'nullable|image|max:5120',
        ], ['e.required' => __('اكتب بريد المدرّب عشان نبعتله رابط تعيين كلمة السر.'), 'e.unique' => __('هذا البريد لمدرّب ثاني.'), 'e.*' => __('البريد الإلكتروني غير صحيح')], ['r' => __('اللقب')]);

        $trainer ??= new Trainer;
        $email = isset($d['e']) && $d['e'] !== '' ? Str::lower(trim($d['e'])) : null;
        $changed = $email && $email !== $trainer->email;
        $trainer->fill(['name' => $d['n'], 'title' => $d['r'] ?? null, 'bio' => $d['b'] ?? null]);
        if ($email || ! $trainer->exists) {
            $trainer->email = $email;
        }
        if ($changed && $trainer->exists) {
            // إيميل جديد = حساب جديد: كلمة السر القديمة بتنلغى وبيعيّن وحدة جديدة من الرابط
            $trainer->forceFill(['password' => null, 'joined_at' => null, 'remember_token' => null]);
        }
        if ($request->file('img')) {
            $trainer->photo = $this->store($request->file('img'), 'trainers');
        }
        $trainer->save();

        return $this->ok($request, $changed ? ['mail' => $trainer->sendSetPasswordLink() ? 'sent' : 'failed'] : []);
    }

    /** إعادة إرسال رابط تعيين كلمة السر للمدرّب */
    public function trainerInvite(Request $request, Trainer $trainer): JsonResponse
    {
        abort_unless($trainer->email, 422, __('أضف بريد للمدرّب أول.'));

        return $this->ok($request, ['mail' => $trainer->sendSetPasswordLink() ? 'sent' : 'failed']);
    }

    public function trainerDestroy(Request $request, Trainer $trainer): JsonResponse
    {
        $trainer->delete();

        return $this->ok($request);
    }

    /* ---------- الطلاب وطلبات التسجيل ---------- */

    public function studentStore(Request $request): JsonResponse
    {
        $d = $request->validate(['n' => 'required|string|max:120', 'ph' => 'required|string|max:30', 'e' => 'nullable|email', 'c' => 'required|string', 'pay' => 'required|in:paid,due,late']);
        $course = $this->course($d['c']);
        DB::transaction(function () use ($d, $course) {
            $e = Enrollment::create(['name' => $d['n'], 'phone' => $d['ph'], 'email' => $d['e'] ?? null, 'course_id' => $course->id, 'status' => 'active']);
            Payment::create(['enrollment_id' => $e->id, 'course_id' => $course->id, 'payer_name' => $e->name, 'amount' => $course->price,
                'status' => $d['pay'], 'paid_at' => $d['pay'] === 'paid' ? now() : null, 'method' => $d['pay'] === 'paid' ? 'نقدًا' : null, 'due_date' => now()->addDays(14)]);
        });

        return $this->ok($request);
    }

    public function studentUpdate(Request $request, Enrollment $enrollment): JsonResponse
    {
        $enrollment->update($request->validate(['status' => 'sometimes|in:active,suspended,graduated', 'progress' => 'sometimes|integer|min:0|max:100']));
        if ($enrollment->status === 'graduated' && ! Certificate::where('enrollment_id', $enrollment->id)->exists()) {
            Certificate::create(['enrollment_id' => $enrollment->id, 'course_id' => $enrollment->course_id, 'student_name' => $enrollment->name]);
        }

        return $this->ok($request);
    }

    public function requestDecide(Request $request, Enrollment $enrollment, string $decision): JsonResponse
    {
        abort_unless($enrollment->status === 'pending', 422, __('الطلب انحسم من قبل'));
        if ($decision === 'approve') {
            $enrollment->update(['status' => 'active', 'approved_at' => now()]);
            // الطالب رفع إشعار دفع مع طلبه: بتنسجل الرسوم مدفوعة بالتحويل، وإلا دفعة مستحقة
            if ($enrollment->course && ! $enrollment->payments()->exists()) {
                $paid = (bool) $enrollment->receipt;
                Payment::create(['enrollment_id' => $enrollment->id, 'course_id' => $enrollment->course_id, 'payer_name' => $enrollment->name,
                    'amount' => $enrollment->course->price, 'status' => $paid ? 'paid' : 'due', 'method' => $paid ? 'تحويل (إشعار مرفوع)' : null,
                    'paid_at' => $paid ? now() : null, 'due_date' => now()->addDays(14)]);
            }
        } else {
            $enrollment->update(['status' => 'rejected']);
        }

        return $this->ok($request);
    }

    /* ---------- تسليمات المهام ---------- */

    public function submissionGrade(Request $request, TaskSubmission $submission): JsonResponse
    {
        $max = (int) $submission->task?->max_grade;
        $d = $request->validate(['grade' => 'required|integer|min:0|max:'.max($max, 0), 'feedback' => 'nullable|string|max:5000'],
            ['grade.*' => __('العلامة لازم تكون بين 0 و :max', ['max' => $max])]);
        $submission->update(['grade' => $d['grade'], 'feedback' => $d['feedback'] ?? null, 'graded_at' => now()]);

        return $this->ok($request);
    }

    /** إشعار الدفع المرفوع مع طلب التسجيل */
    public function receipt(Enrollment $enrollment): StreamedResponse
    {
        abort_unless($enrollment->receipt && Storage::disk('local')->exists($enrollment->receipt), 404);

        return Storage::disk('local')->response($enrollment->receipt, $enrollment->receipt_name ?: basename($enrollment->receipt));
    }

    public function submissionFile(TaskSubmission $submission): StreamedResponse
    {
        abort_unless($submission->file, 404);

        return Storage::disk('local')->download($submission->file, $submission->file_name ?: basename($submission->file));
    }

    /* ---------- المدفوعات والشهادات ---------- */

    public function paymentStore(Request $request): JsonResponse
    {
        $d = $request->validate(['eid' => 'required|integer|exists:enrollments,id', 'a' => 'required|integer|min:1', 'm' => 'required|string|max:30', 'n' => 'nullable|string|max:190']);
        $e = Enrollment::find($d['eid']);
        // لو عنده دفعة مستحقة أو متأخرة بنفس المبلغ بنسكّرها، وإلا بنسجّل دفعة جديدة
        $open = $e->payments()->whereIn('status', ['due', 'late'])->where('amount', $d['a'])->first();
        if ($open) {
            $open->update(['status' => 'paid', 'method' => $d['m'], 'paid_at' => now(), 'note' => $d['n'] ?? $open->note]);
        } else {
            Payment::create(['enrollment_id' => $e->id, 'course_id' => $e->course_id, 'payer_name' => $e->name, 'amount' => $d['a'],
                'method' => $d['m'], 'status' => 'paid', 'paid_at' => now(), 'note' => $d['n'] ?? null]);
        }

        return $this->ok($request);
    }

    public function paymentPaid(Request $request, Payment $payment): JsonResponse
    {
        $payment->update(['status' => 'paid', 'method' => $request->validate(['m' => 'required|string|max:30'])['m'], 'paid_at' => now()]);

        return $this->ok($request);
    }

    public function certificateIssue(Request $request, Certificate $certificate): JsonResponse
    {
        $certificate->issue();

        return $this->ok($request);
    }

    public function certificateStore(Request $request): JsonResponse
    {
        $d = $request->validate(['eid' => 'required|integer|exists:enrollments,id', 'c' => 'required|string']);
        $e = Enrollment::find($d['eid']);
        Certificate::create(['enrollment_id' => $e->id, 'course_id' => $this->course($d['c'])->id, 'student_name' => $e->name])->issue();

        return $this->ok($request);
    }

    /* ---------- الرسائل ---------- */

    public function messageRead(Request $request, ContactMessage $message): JsonResponse
    {
        $message->read_at ??= now();
        $message->save();

        return $this->ok($request);
    }

    public function messageReply(Request $request, ContactMessage $message): JsonResponse
    {
        $message->update(['reply' => $request->validate(['r' => 'required|string|max:5000'], [], ['r' => __('الرد')])['r'], 'replied_at' => now(), 'read_at' => $message->read_at ?? now()]);

        return $this->ok($request);
    }

    /* ---------- الإعدادات والمشرفون ---------- */

    public function settings(Request $request): JsonResponse
    {
        $d = $request->validate(['full_name' => 'nullable|string|max:190', 'phone' => 'nullable|string|max:40', 'whatsapp' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:190', 'address' => 'nullable|string|max:190', 'hours' => 'nullable|string|max:190', 'currency' => 'nullable|string|max:40', 'payment' => 'nullable|string|max:2000']);
        SiteSetting::put('academy', $d);

        return $this->ok($request);
    }

    public function adminStore(Request $request): JsonResponse
    {
        $d = $request->validate(['n' => 'required|string|max:120', 'e' => 'required|email|unique:admins,email', 'r' => 'required|string|max:40', 'password' => 'required|string|min:8'],
            ['e.unique' => __('هذا البريد إله حساب إدارة من قبل.'), 'password.min' => __('كلمة السر 8 خانات على الأقل.')]);
        Admin::create(['name' => $d['n'], 'email' => $d['e'], 'role' => $d['r'], 'password' => $d['password']]);

        return $this->ok($request);
    }

    /* ---------- محتوى الموقع ---------- */

    public function contentSave(Request $request): JsonResponse
    {
        SiteContent::saveDraft($request->validate(['sections' => 'required|array'])['sections']);

        return $this->ok($request);
    }

    public function contentPublish(Request $request): JsonResponse
    {
        SiteContent::publish($request->user('admin')->name);

        return $this->ok($request);
    }

    public function contentRevert(Request $request): JsonResponse
    {
        SiteContent::revert();

        return $this->ok($request);
    }

    public function contentImage(Request $request): JsonResponse
    {
        $request->validate(['file' => 'required|image|max:5120']);
        $path = $this->store($request->file('file'), 'content');

        return response()->json(['path' => $path, 'url' => Storage::disk('public')->url($path)]);
    }
}
