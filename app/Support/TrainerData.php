<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Trainer;
use App\Support\Media\ChunkedUpload;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Storage;

/**
 * بيانات لوحة المدرّب (/trainer). نفس شكل بيانات لوحة الإدارة (AdminData) عشان نفس الشاشات تشتغل،
 * بس فيها دورات المدرّب وطلابها فقط، وبدون أي بيانات مالية أو بيانات دورات مدرّبين ثانيين.
 */
class TrainerData
{
    /** حالات الطالب اللي بتظهر للمدرّب (الطلبات الجديدة والمرفوضة لأ) */
    public const STUDENT_STATUSES = ['active', 'graduated', 'suspended'];

    public static function boot(Trainer $trainer): array
    {
        $courses = AdminData::courseQuery()->where('trainer_id', $trainer->id)->get();
        $ids = $courses->pluck('id');

        $enrollments = Enrollment::with(['course', 'submissions', 'lessonProgress'])
            ->whereIn('course_id', $ids)->whereIn('status', self::STUDENT_STATUSES)->latest('id')->get();
        $pending = Enrollment::whereIn('course_id', $ids)->where('status', 'pending')->count();

        $taskCount = $courses->mapWithKeys(fn ($c) => [$c->id => $c->tasks->count()]);
        $toGrade = $courses->sum(fn ($c) => $c->tasks->sum(fn ($t) => $t->submissions->whereNotNull('submitted_at')->whereNull('graded_at')->count()));

        // الجلسات الجاية (دروس من نوع «جلسة مع المدرّب» إلها موعد)
        $live = Lesson::with('module.course')->where('type', 'live')->where('starts_at', '>=', now()->subHours(2))
            ->whereHas('module', fn ($q) => $q->whereIn('course_id', $ids))->orderBy('starts_at')->limit(6)->get();

        $students = $enrollments->map(function (Enrollment $e) use ($taskCount) {
            $subs = $e->submissions->whereNotNull('submitted_at');
            $graded = $subs->whereNotNull('graded_at');
            $last = collect([$e->lessonProgress->max('completed_at'), $subs->max('submitted_at'), $e->approved_at, $e->created_at])->filter()->max();

            return [
                'id' => $e->code(), 'eid' => $e->id, 'n' => $e->name, 'ph' => (string) $e->phone, 'em' => (string) $e->email, 'c' => $e->course?->slug,
                'p' => (int) $e->progress, 'pay' => null, 'st' => $e->status, 'j' => AdminData::date($e->approved_at ?? $e->created_at),
                'sub' => $subs->count(), 'of' => (int) ($taskCount[$e->course_id] ?? 0), 'wait' => $subs->whereNull('graded_at')->count(),
                'last' => $last ? AdminData::ago($last) : '—', 'idle' => $last && CarbonImmutable::parse($last)->lt(now()->subDays(10)) ? 1 : 0,
            ];
        });

        $notes = array_values(array_filter([
            $toGrade ? ['edit', __(':n تسليمات بانتظار تصحيحك', ['n' => $toGrade]), __('صحّحها عشان الطلاب يشوفوا علاماتهم'), 'grading'] : null,
            ($idle = $students->where('st', 'active')->where('idle', 1)->count()) ? ['clock', __(':n طلاب ما فتحوا الدورة من أكثر من 10 أيام', ['n' => $idle]), __('تابع معهم'), 'students'] : null,
            $pending ? ['user-plus', __(':n طلبات تسجيل جديدة على دوراتك', ['n' => $pending]), __('إدارة الأكاديمية بتوافق عليها'), 'courses'] : null,
        ]));

        $active = $students->where('st', 'active');

        return [
            'role' => 'trainer',
            'api' => url('/trainer/api'),
            'upload' => ChunkedUpload::client(),
            'site' => route('home'),
            'asset' => asset('assets'),
            'storage' => rtrim(Storage::disk('public')->url(''), '/').'/',
            'me' => ['n' => $trainer->name, 'r' => $trainer->title ? Lang::t($trainer->title) : __('مدرّب'), 'ini' => AdminData::initials($trainer->name)],
            'cats' => Category::whereIn('id', $courses->pluck('category_id')->filter())->get()->map(fn ($c) => ['id' => $c->slug, 'db' => $c->id, 't' => $c->name, 'ic' => $c->icon, 'c' => $c->color, 'd' => '', 'n' => 0])->all(),
            'trainers' => [['id' => 't'.$trainer->id, 'db' => $trainer->id, 'n' => $trainer->name, 'r' => (string) $trainer->title, 'ini' => AdminData::initials($trainer->name)]],
            'courses' => AdminData::courseRows($courses),
            'curriculum' => AdminData::curriculum($courses, 'trainer.submission'),
            'students' => $students->values()->all(),
            'live' => $live->map(fn ($l) => ['t' => $l->title, 'c' => $l->module?->course?->slug, 'at' => $l->starts_at->format('Y-m-d\TH:i'), 'loc' => (string) $l->location, 'url' => (string) $l->video_url])->all(),
            'pendingReq' => $pending,
            'notes' => $notes,
            'stats' => [
                'courses' => $courses->count(),
                'students' => $students->count(),
                'active' => $active->count(),
                'graduated' => $students->where('st', 'graduated')->count(),
                'toGrade' => $toGrade,
                'avg' => $active->count() ? (int) round($active->avg('p')) : 0,
            ],
            // أقسام الإدارة: فاضية للمدرّب (الواجهة ما بتعرضها أصلًا)
            'requests' => [], 'payments' => [], 'certs' => [], 'msgs' => [], 'admins' => [],
            'months' => [], 'rev' => [], 'enr' => [], 'revW' => [], 'methods' => [], 'content' => [], 'contentDirty' => false, 'contentMeta' => '', 'academy' => [],
        ];
    }
}
