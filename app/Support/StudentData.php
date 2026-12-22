<?php

namespace App\Support;

use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseTask;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\Payment;
use App\Models\TaskSubmission;
use App\Models\Trainer;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/**
 * كل اللي بتعرضه لوحة الطالب، من قاعدة البيانات.
 * mode = light: ما عنده دورة مفتوحة (جديد أو طلبه قيد المراجعة) فبنعرض لوحة خفيفة يختار منها دورة.
 * mode = full : عنده دورة مقبولة واحدة على الأقل.
 */
class StudentData
{
    private const AR_DAYS = ['أحد', 'اثنين', 'ثلاثاء', 'أربعاء', 'خميس', 'جمعة', 'سبت'];

    public static function for(User $user): array
    {
        $enrollments = $user->enrollments()->with(['course.category', 'course.trainer', 'payments', 'certificate'])->latest('id')->get()
            ->filter(fn (Enrollment $e) => $e->course !== null)->values();

        $open = $enrollments->filter->isOpen()->values();
        $requests = $enrollments->whereIn('status', ['pending', 'rejected'])
            // طلب مرفوض لدورة انقبل فيها بعدين ما بيلزم يظهر
            ->reject(fn ($e) => $e->status === 'rejected' && $open->contains('course_id', $e->course_id))
            ->values();
        $suspended = $enrollments->where('status', 'suspended')->values();

        $courses = $open->concat($suspended)->map(fn (Enrollment $e) => static::courseCard($e))->values();
        $done = $courses->flatMap(fn ($c) => $c['doneKeys']);

        $mode = $open->isEmpty() ? 'light' : 'full';
        $tasks = static::tasks($open);
        $first = explode(' ', trim($user->name))[0];

        return [
            'mode' => $mode,
            'first' => $first,
            'courses' => $courses,
            'requests' => $requests->map(fn (Enrollment $e) => [
                'id' => $e->id, 'status' => $e->status, 'title' => $e->course->title, 'slug' => $e->course->slug,
                'img' => $e->course->imageUrl(), 'when' => AdminData::date($e->created_at), 'receipt' => (bool) $e->receipt, 'ago' => AdminData::ago($e->updated_at),
            ])->all(),
            'catalog' => static::catalog($enrollments),
            'categories' => Courses::categories(),
            'stats' => static::stats($open, $courses, $done),
            'activity' => static::activity($open),
            'tasks' => $tasks,
            'materials' => static::materials($open),
            'certificates' => static::certificates($open),
            'payments' => static::payments($enrollments),
            'receipts' => static::receipts($enrollments, $open),
            'trainers' => Trainer::whereIn('id', $open->pluck('course.trainer_id')->filter()->unique())->get()
                ->map(fn ($t) => ['ini' => AdminData::initials($t->name), 'name' => $t->name, 'title' => (string) $t->title])->all(),
            'tickets' => ContactMessage::where('user_id', $user->id)->latest('id')->limit(10)->get()->map(fn ($m) => [
                'subject' => $m->subject ?: 'بدون موضوع', 'when' => AdminData::ago($m->created_at), 'reply' => (string) $m->reply, 'replied' => (bool) $m->replied_at,
            ])->all(),
            'notes' => $notes = static::notes($user, $enrollments, $open),
            'unread' => collect($notes)->contains(fn ($n) => ! $user->notes_seen_at || $n['at']->gt($user->notes_seen_at)),
            'continue' => $courses->where('status', 'active')->sortByDesc('touched')->first() ?? $courses->first(),
        ];
    }

    /** بطاقة دورة الطالب: التقدّم، الخطوة الجاية، رابط الدخول */
    private static function courseCard(Enrollment $e): array
    {
        $course = $e->course;
        $keys = Learning::keys($course);
        $doneKeys = array_values(array_intersect(Learning::doneKeys($e), $keys));
        $next = Learning::nextKey($e, $keys, $doneKeys);
        $step = $next ? collect(Learning::outline($course))->flatMap(fn ($s) => $s['steps'])->firstWhere('key', $next) : null;
        $percent = $keys ? (int) floor(count($doneKeys) / count($keys) * 100) : 0;
        $lastStep = LessonProgress::where('enrollment_id', $e->id)->max('updated_at');
        $touched = max($e->approved_at?->timestamp ?? 0, $lastStep ? CarbonImmutable::parse($lastStep)->timestamp : 0, $e->updated_at?->timestamp ?? 0);

        return [
            'id' => $e->id, 'slug' => $course->slug, 'title' => $course->title, 'img' => $course->imageUrl(), 'cat' => $course->category?->name ?? 'دورة',
            'trainer' => $course->trainer?->name, 'status' => $e->status, 'percent' => $percent, 'total' => count($keys), 'done' => count($doneKeys), 'doneKeys' => $doneKeys,
            'next' => $step ? $step['title'] : null, 'nextKey' => $next, 'nextType' => $step ? Learning::TYPES[$step['type']][1] : null,
            'url' => route('learn', $course->slug).($next ? '#'.$next : ''), 'touched' => $touched,
            'certificate' => $e->certificate,
        ];
    }

    /** الدورات المتاحة للتقديم، مع حالة الطالب بكل وحدة */
    private static function catalog(Collection $enrollments): array
    {
        $mine = $enrollments->whereIn('status', ['pending', 'active', 'graduated', 'suspended'])->keyBy('course_id');

        return Course::visible()->with(['category', 'trainer'])->withCount('modules')->orderBy('sort')->orderBy('id')->get()
            ->map(fn (Course $c) => [
                'slug' => $c->slug, 'title' => $c->title, 'img' => $c->imageUrl(), 'cat' => $c->category?->name ?? 'دورة', 'catSlug' => $c->category?->slug,
                'trainer' => $c->trainer?->name, 'hours' => $c->hours, 'weeks' => $c->weeks, 'mode' => $c->mode, 'level' => $c->level, 'price' => $c->price,
                'desc' => (string) $c->description, 'closed' => $c->status === 'closed', 'hot' => $c->featured_rank,
                'mine' => $mine->get($c->id)?->status,
            ])->sortBy(fn ($c) => [$c['mine'] ? 1 : 0, $c['hot'] ?? 99])->values()->all();
    }

    private static function stats(Collection $open, Collection $courses, Collection $done): array
    {
        $active = $courses->where('status', 'active');
        $avg = $active->count() ? (int) round($active->avg('percent')) : ($courses->count() ? (int) round($courses->avg('percent')) : 0);
        $weekAgo = now()->subDays(7);
        $doneWeek = LessonProgress::whereIn('enrollment_id', $open->pluck('id'))->where('completed_at', '>=', $weekAgo)->count()
            + TaskSubmission::whereIn('enrollment_id', $open->pluck('id'))->where('submitted_at', '>=', $weekAgo)->count();
        $issued = Certificate::whereIn('enrollment_id', $open->pluck('id'))->whereNotNull('issued_at')->count();
        $ready = Certificate::whereIn('enrollment_id', $open->pluck('id'))->whereNull('issued_at')->count();
        $newThisMonth = $open->filter(fn ($e) => $e->approved_at && $e->approved_at->gte(now()->startOfMonth()))->count();

        return [
            'avg' => $avg,
            'cards' => [
                ['layers', $active->count(), 'دورات قيد الدراسة', $newThisMonth ? '+'.$newThisMonth.' هالشهر' : ''],
                ['chart', $avg.'%', 'نسبة الإنجاز', $courses->sum('total') ? $courses->sum('done').' من '.$courses->sum('total').' خطوة' : ''],
                ['check-c', $done->count(), 'خطوات خلّصتها', $doneWeek ? '+'.$doneWeek.' هالأسبوع' : ''],
                ['award', $issued, 'شهادات موثّقة', $ready ? $ready.' قيد الإصدار' : ''],
            ],
        ];
    }

    /** الخطوات اللي خلّصها آخر 7 أيام، يوم بيوم */
    private static function activity(Collection $open): array
    {
        $ids = $open->pluck('id');
        $from = now()->startOfDay()->subDays(13);
        $dates = LessonProgress::whereIn('enrollment_id', $ids)->where('completed_at', '>=', $from)->pluck('completed_at')
            ->concat(TaskSubmission::whereIn('enrollment_id', $ids)->where('submitted_at', '>=', $from)->pluck('submitted_at'))
            ->map(fn ($d) => CarbonImmutable::parse($d));
        $days = collect(range(6, 0))->map(fn ($i) => now()->startOfDay()->subDays($i));
        $week = $days->map(fn ($d) => [self::AR_DAYS[$d->dayOfWeek], $dates->filter(fn ($x) => $x->isSameDay($d))->count()])->all();
        $thisWeek = array_sum(array_column($week, 1));
        $lastWeek = $dates->filter(fn ($x) => $x->lt(now()->startOfDay()->subDays(6)))->count();

        return ['days' => $week, 'total' => $thisWeek, 'change' => $lastWeek ? (int) round(($thisWeek / $lastWeek - 1) * 100) : null];
    }

    /** مهام دوراته: الجاية (ما سلّمها) والنتائج (سلّمها) */
    private static function tasks(Collection $open): array
    {
        $byCourse = $open->where('status', 'active')->keyBy('course_id');
        $all = CourseTask::with('course')->whereIn('course_id', $open->pluck('course_id'))->orderByRaw('due_date is null')->orderBy('due_date')->get();
        $subs = TaskSubmission::whereIn('enrollment_id', $open->pluck('id'))->whereNotNull('submitted_at')->get()->keyBy('course_task_id');

        $upcoming = $all->filter(fn ($t) => ! $subs->has($t->id) && $byCourse->has($t->course_id))->values()->map(fn ($t) => [
            'title' => $t->title, 'course' => $t->course->title, 'due' => $t->due_date ? AdminData::date($t->due_date) : 'بدون موعد',
            'late' => $t->due_date && $t->due_date->endOfDay()->isPast(), 'grade' => $t->max_grade, 'how' => $t->kindLabel(),
            'url' => route('learn', $t->course->slug).'#t'.$t->id,
        ])->all();

        $results = $subs->values()->sortByDesc('submitted_at')->map(function (TaskSubmission $s) use ($all) {
            $t = $all->firstWhere('id', $s->course_task_id);
            if (! $t) {
                return null;
            }

            return [
                'title' => $t->title, 'course' => $t->course->title, 'when' => AdminData::date($s->submitted_at), 'graded' => $s->isGraded(),
                'grade' => $s->grade, 'max' => $t->max_grade, 'percent' => $s->isGraded() && $t->max_grade ? (int) round($s->grade / $t->max_grade * 100) : null,
                'feedback' => (string) $s->feedback, 'url' => route('learn', $t->course->slug).'#t'.$t->id,
            ];
        })->filter()->values()->all();

        $graded = collect($results)->whereNotNull('percent');

        return ['upcoming' => $upcoming, 'results' => $results, 'avg' => $graded->count() ? (int) round($graded->avg('percent')) : null];
    }

    /** ملفات دوراته ومرفقات الدروس */
    private static function materials(Collection $open): array
    {
        $items = [];
        foreach ($open as $e) {
            $course = Learning::load($e->course);
            foreach ($course->modules as $m) {
                foreach ($m->lessons as $l) {
                    if ($l->attachment) {
                        $items[] = ['name' => $l->title, 'meta' => 'مرفق درس · '.$m->title, 'ext' => strtolower(pathinfo($l->attachment, PATHINFO_EXTENSION)) ?: 'file',
                            'url' => Storage::disk('public')->url($l->attachment), 'course' => $course->slug, 'courseTitle' => $course->title];
                    }
                }
            }
            foreach ($course->files as $f) {
                $items[] = ['name' => $f->name, 'meta' => strtoupper($f->ext).' · '.AdminData::size($f->size), 'ext' => $f->ext,
                    'url' => Storage::disk('public')->url($f->path), 'course' => $course->slug, 'courseTitle' => $course->title];
            }
        }

        return $items;
    }

    private static function certificates(Collection $open): array
    {
        return $open->map(function (Enrollment $e) {
            $c = $e->certificate;

            return [
                'title' => $e->course->title, 'name' => $e->name,
                'state' => $c?->issued_at ? 'issued' : ($c ? 'ready' : 'locked'),
                'number' => $c?->number, 'date' => $c?->issued_at ? AdminData::date($c->issued_at) : null,
                'percent' => (int) $e->progress, 'id' => $c?->id,
            ];
        })->sortBy(fn ($c) => ['issued' => 0, 'ready' => 1, 'locked' => 2][$c['state']])->values()->all();
    }

    private static function payments(Collection $enrollments): array
    {
        $rows = Payment::with('course')->whereIn('enrollment_id', $enrollments->pluck('id'))->orderBy('due_date')->orderBy('id')->get();
        $total = (int) $rows->sum('amount');
        $paid = (int) $rows->where('status', 'paid')->sum('amount');
        $next = $rows->whereIn('status', ['due', 'late'])->sortBy('due_date')->first();

        return [
            'cards' => [
                ['pay', static::money($total), 'مجموع الرسوم'],
                ['check-c', static::money($paid), 'المدفوع'],
                ['clock', static::money($total - $paid), 'المتبقي'],
                ['calendar', $next?->due_date ? AdminData::date($next->due_date) : '—', 'الدفعة الجاية'],
            ],
            'rows' => $rows->map(fn (Payment $p) => [
                'label' => $p->note ?: 'رسوم الدورة', 'invoice' => $p->invoice_no, 'course' => $p->course?->title ?? '—',
                'date' => AdminData::date($p->status === 'paid' ? ($p->paid_at ?? $p->due_date) : $p->due_date), 'amount' => static::money($p->amount),
                'status' => $p->status,
            ])->all(),
        ];
    }

    /**
     * إشعارات الدفع اللي بعتها الطالب مع طلبات التسجيل، وكل واحد وين وصل:
     * review = الإدارة لسا بتراجعه، ok = انقبل الطلب وتأكّد الدفع، rejected = ما انقبل.
     */
    private static function receipts(Collection $enrollments, Collection $open): array
    {
        return $enrollments
            ->filter(fn (Enrollment $e) => $e->receipt || $e->status === 'pending')
            // طلب مرفوض لدورة انقبل فيها بعدين ما بيلزم يظهر
            ->reject(fn (Enrollment $e) => $e->status === 'rejected' && $open->contains('course_id', $e->course_id))
            ->map(function (Enrollment $e) {
                $state = match ($e->status) {
                    'pending' => 'review', 'rejected' => 'rejected', default => 'ok'
                };
                $payment = $e->payments->sortBy('id')->first();

                return [
                    'id' => $e->id, 'state' => $state, 'title' => $e->course->title, 'img' => $e->course->imageUrl(),
                    'sent' => AdminData::date($e->created_at), 'decided' => $state === 'review' ? null : AdminData::date($e->approved_at ?? $e->updated_at),
                    'amount' => static::money((int) ($payment?->amount ?? $e->course->price)),
                    'file' => $e->receipt ? route('dashboard.receipt', $e) : null, 'file_name' => $e->receipt_name ?: 'إشعار الدفع',
                    'invoice' => $state === 'ok' ? $payment?->invoice_no : null,
                ];
            })->values()->all();
    }

    public static function money(int $n): string
    {
        return number_format($n).' ₪';
    }

    /** إشعارات الطالب من اللي صار على حسابه */
    private static function notes(User $user, Collection $enrollments, Collection $open): array
    {
        $n = [];
        foreach ($enrollments as $e) {
            if ($e->approved_at) {
                $n[] = ['check-c', 'انقبل طلبك بدورة «'.$e->course->title.'»، ودروسك صارت مفتوحة', $e->approved_at, route('learn', $e->course->slug)];
            }
            if ($e->status === 'rejected') {
                $n[] = ['info', 'ما انقبل طلبك بدورة «'.$e->course->title.'». تقدر تتواصل معنا لو عندك سؤال', $e->updated_at, '#support'];
            }
            if ($e->certificate?->issued_at) {
                $n[] = ['award', 'صدرت شهادة «'.$e->course->title.'»', $e->certificate->issued_at, '#certificates'];
            }
            foreach ($e->payments->whereIn('status', ['due', 'late']) as $p) {
                $n[] = ['pay', ($p->status === 'late' ? 'دفعة متأخرة: ' : 'دفعة مستحقة: ').static::money($p->amount).' لدورة «'.$e->course->title.'»', $p->created_at, '#payments'];
            }
        }
        foreach (TaskSubmission::with('task')->whereIn('enrollment_id', $open->pluck('id'))->whereNotNull('graded_at')->get() as $s) {
            $n[] = ['quiz', 'نزلت علامة «'.$s->task?->title.'»: '.$s->grade.' من '.$s->task?->max_grade, $s->graded_at, '#tasks'];
        }
        foreach (ContactMessage::where('user_id', $user->id)->whereNotNull('replied_at')->get() as $m) {
            $n[] = ['chat', 'ردّينا على رسالتك: '.($m->subject ?: 'بدون موضوع'), $m->replied_at, '#support'];
        }

        return collect($n)->map(fn ($x) => ['icon' => $x[0], 'text' => $x[1], 'at' => CarbonImmutable::parse($x[2]), 'ago' => AdminData::ago($x[2]), 'href' => $x[3]])
            ->sortByDesc('at')->take(8)->values()->all();
    }
}
