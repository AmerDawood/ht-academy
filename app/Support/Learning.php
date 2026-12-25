<?php

namespace App\Support;

use App\Models\Course;
use App\Models\CourseTask;
use App\Models\Enrollment;
use App\Models\Lesson;

/**
 * خطوات الدورة وتقدّم الطالب فيها.
 * الخطوات = دروس الوحدات ومهامها بالترتيب اللي حطّه الأدمن (sort مشترك بين الدروس والمهام).
 * المهام اللي مش داخل وحدة بتتجمّع بقسم أخير «مهام الدورة».
 * مفتاح الخطوة: l{id} للدرس، t{id} للمهمة.
 */
class Learning
{
    /** نوع الخطوة => [الأيقونة، الاسم] */
    public const TYPES = [
        'video' => ['play', 'فيديو'],
        'text' => ['doc', 'درس مكتوب'],
        'live' => ['users', 'جلسة مع المدرّب'],
        'quiz' => ['quiz', 'اختبار'],
        'file' => ['download', 'ملف للتحميل'],
        'task' => ['edit', 'مهمة'],
    ];

    public static function load(Course $course): Course
    {
        return $course->loadMissing(['modules.lessons', 'modules.tasks.questions', 'modules.tasks.lesson', 'tasks.questions', 'tasks.lesson', 'trainer', 'category', 'files']);
    }

    /**
     * أقسام الدورة بخطواتها:
     * [['id' => رقم الوحدة أو null, 'title' => ..., 'steps' => [['key', 'kind' => lesson|task, 'type', 'title', 'duration', 'model'], ...]], ...]
     */
    public static function outline(Course $course): array
    {
        static::load($course);
        $sections = [];
        foreach ($course->modules as $m) {
            $steps = $m->lessons->map(fn (Lesson $l) => static::lessonStep($l))
                ->concat($m->tasks->map(fn (CourseTask $t) => static::taskStep($t)))
                ->sortBy([['sort', 'asc'], ['kind', 'asc'], ['id', 'asc']])->values()->all();
            $sections[] = ['id' => $m->id, 'title' => Lang::t($m->title), 'steps' => $steps];
        }

        $loose = $course->tasks->whereNull('course_module_id')->sortBy([['sort', 'asc'], ['id', 'asc']])->values();
        if ($loose->isNotEmpty()) {
            $sections[] = ['id' => null, 'title' => __('مهام الدورة'), 'steps' => $loose->map(fn (CourseTask $t) => static::taskStep($t))->all()];
        }

        return $sections;
    }

    private static function lessonStep(Lesson $l): array
    {
        $type = array_key_exists($l->type, self::TYPES) ? $l->type : 'video';

        return ['key' => 'l'.$l->id, 'id' => $l->id, 'kind' => 'lesson', 'type' => $type, 'title' => Lang::t($l->title), 'duration' => Lang::t((string) $l->duration), 'sort' => $l->sort, 'model' => $l];
    }

    private static function taskStep(CourseTask $t): array
    {
        return ['key' => 't'.$t->id, 'id' => $t->id, 'kind' => 'task', 'type' => 'task', 'title' => Lang::t($t->title), 'duration' => $t->due_date ? __('التسليم :date', ['date' => AdminData::date($t->due_date)]) : '', 'sort' => $t->sort, 'model' => $t];
    }

    /** كل مفاتيح الخطوات بالترتيب */
    public static function keys(Course $course): array
    {
        return collect(static::outline($course))->flatMap(fn ($s) => array_column($s['steps'], 'key'))->all();
    }

    /** الخطوات اللي خلّصها الطالب: دروس علّمها كمكتملة، ومهام سلّمها */
    public static function doneKeys(Enrollment $e): array
    {
        $lessons = $e->lessonProgress()->whereNotNull('completed_at')->pluck('lesson_id')->map(fn ($id) => 'l'.$id);
        $tasks = $e->submissions()->whereNotNull('submitted_at')->pluck('course_task_id')->map(fn ($id) => 't'.$id);

        return $lessons->concat($tasks)->values()->all();
    }

    /** بيحسب نسبة التقدّم ويحفظها على التسجيل (وتاريخ الإكمال لما توصل 100%) */
    public static function sync(Enrollment $e): int
    {
        if (! $e->course) {
            return (int) $e->progress;
        }
        $keys = static::keys($e->course);
        $done = count(array_intersect($keys, static::doneKeys($e)));
        $percent = $keys ? (int) floor($done / count($keys) * 100) : 0;

        $e->forceFill([
            'progress' => $percent,
            'completed_at' => $percent === 100 ? ($e->completed_at ?? now()) : null,
        ])->save();

        return $percent;
    }

    /** بعد ما الأدمن يضيف أو يشيل خطوات: بنعيد حساب تقدّم كل طلاب الدورة */
    public static function syncCourse(?Course $course): void
    {
        if (! $course) {
            return;
        }
        $course = $course->fresh();
        foreach ($course->enrollments()->whereIn('status', Enrollment::OPEN)->get() as $e) {
            $e->setRelation('course', $course);
            static::sync($e);
        }
    }

    /** الخطوة اللي لازم يكمل منها: آخر خطوة فتحها لو مش مخلّصة، وإلا أول خطوة مش مخلّصة */
    public static function nextKey(Enrollment $e, ?array $keys = null, ?array $done = null): ?string
    {
        $keys ??= $e->course ? static::keys($e->course) : [];
        $done ??= static::doneKeys($e);
        if (! $keys) {
            return null;
        }
        if ($e->last_step && in_array($e->last_step, $keys, true) && ! in_array($e->last_step, $done, true)) {
            return $e->last_step;
        }
        foreach ($keys as $k) {
            if (! in_array($k, $done, true)) {
                return $k;
            }
        }

        return $keys[0];
    }

    /** يحوّل رابط يوتيوب أو فيميو لرابط تضمين، وإلا null */
    public static function embedUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([\w-]{11})~', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/'.$m[1].'?rel=0';
        }
        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return 'https://player.vimeo.com/video/'.$m[1];
        }

        return null;
    }

    public static function isDirectVideo(?string $url): bool
    {
        return (bool) ($url && preg_match('~\.(mp4|m4v|webm|ogg|ogv|mov)(\?.*)?$~i', $url));
    }
}
