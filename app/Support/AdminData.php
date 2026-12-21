<?php

namespace App\Support;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Trainer;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Storage;

/**
 * كل البيانات اللي بتحتاجها لوحة الإدارة (resources/js/admin/app.js) بنفس الأشكال اللي بيستخدمها الـ JavaScript.
 * بتنبعت مع الصفحة (window.ADMIN) وبترجع بعد كل تعديل.
 */
class AdminData
{
    private const AR_MONTHS = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

    private const AR_DAYS = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];

    public static function date($d): string
    {
        if (! $d) {
            return '—';
        }
        $d = CarbonImmutable::parse($d);

        return $d->day.' '.self::AR_MONTHS[$d->month - 1].' '.$d->year;
    }

    public static function ago($d): string
    {
        $d = CarbonImmutable::parse($d);
        $m = (int) $d->diffInMinutes(now());

        return match (true) {
            $m < 1 => 'الآن',
            $m < 60 => "قبل {$m} دقيقة",
            $m < 24 * 60 => 'قبل '.intdiv($m, 60).' ساعة',
            $m < 48 * 60 => 'أمس',
            default => self::date($d),
        };
    }

    public static function boot(?Admin $me = null): array
    {
        $courses = Course::with(['category', 'trainer', 'modules.lessons', 'modules.tasks', 'tasks.submissions.enrollment', 'tasks.questions', 'tasks.lesson', 'files'])
            ->withCount(['enrollments as stu' => fn ($q) => $q->whereIn('status', ['active', 'graduated', 'suspended'])])
            ->withSum(['payments as rev' => fn ($q) => $q->where('status', 'paid')], 'amount')
            ->orderBy('sort')->orderBy('id')->get();

        $enrollments = Enrollment::with(['course', 'payments'])->latest('id')->get();
        $students = $enrollments->whereNotIn('status', ['pending', 'rejected'])->values();
        $payments = Payment::with('course')->latest('id')->get();

        $months = collect(range(11, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $paid = Payment::where('status', 'paid')->whereNotNull('paid_at')->where('paid_at', '>=', $months->first())->get(['amount', 'paid_at', 'method', 'course_id']);
        $rev = $months->map(fn ($m) => (int) $paid->filter(fn ($p) => $p->paid_at->isSameMonth($m))->sum('amount'))->all();
        $enr = $months->map(fn ($m) => Enrollment::whereBetween('created_at', [$m, $m->copy()->endOfMonth()])->count())->all();
        $week = collect(range(6, 0))->map(fn ($i) => now()->startOfDay()->subDays($i));
        $methods = $paid->whereNotNull('method')->groupBy('method')->map->count();
        $methodTotal = max(1, $methods->sum());

        $byStatus = $enrollments->countBy('status');
        $pending = $byStatus['pending'] ?? 0;
        $late = $payments->where('status', 'late')->count();
        $unread = ContactMessage::whereNull('read_at')->count();
        $ready = Certificate::whereNull('issued_at')->count();
        $thisMonth = $months->last();
        $revThis = $rev[11] ?? 0;
        $revPrev = $rev[10] ?? 0;

        $notes = array_values(array_filter([
            $pending ? ['user-plus', "{$pending} طلبات تسجيل جديدة بانتظار موافقتك", self::agoOr(Enrollment::where('status', 'pending')->max('created_at')), 'requests'] : null,
            $late ? ['pay', "{$late} دفعات متأخرة", 'تحتاج متابعة', 'payments'] : null,
            $unread ? ['chat', "{$unread} رسائل جديدة", self::agoOr(ContactMessage::whereNull('read_at')->max('created_at')), 'messages'] : null,
            $ready ? ['award', "{$ready} شهادات جاهزة للإصدار", 'بانتظار الإصدار', 'certificates'] : null,
        ]));

        return [
            'api' => url('/admin/api'),
            'site' => route('home'),
            'asset' => asset('assets'),
            'storage' => rtrim(Storage::disk('public')->url(''), '/').'/',
            'me' => $me ? ['n' => $me->name, 'r' => $me->role, 'ini' => self::initials($me->name)] : null,
            'cats' => Category::withCount('courses')->orderBy('sort')->orderBy('id')->get()->map(fn ($c) => ['id' => $c->slug, 'db' => $c->id, 't' => $c->name, 'ic' => $c->icon, 'c' => $c->color, 'd' => (string) $c->description, 'n' => $c->courses_count])->all(),
            'trainers' => Trainer::orderBy('id')->get()->map(fn ($t) => ['id' => 't'.$t->id, 'db' => $t->id, 'n' => $t->name, 'r' => (string) $t->title, 'b' => (string) $t->bio, 'ini' => self::initials($t->name)])->all(),
            'courses' => $courses->map(fn (Course $c) => [
                'id' => $c->slug, 'db' => $c->id, 't' => $c->title, 'en' => (string) $c->title_en, 'cat' => $c->category?->slug, 'tr' => $c->trainer_id ? 't'.$c->trainer_id : null,
                'lvl' => $c->level, 'mode' => $c->mode, 'hours' => $c->hours, 'weeks' => $c->weeks, 'price' => $c->price,
                'img' => $c->image, 'imgUrl' => $c->imageUrl(), 'st' => $c->status, 'hot' => $c->featured_rank,
                'stu' => (int) $c->stu, 'rev' => (int) $c->rev, 'rate' => 0,
                'd' => (string) $c->description, 'learn' => implode("\n", $c->learn ?? []), 'who' => implode("\n", $c->audience ?? []), 'req' => (string) $c->requirements,
            ])->all(),
            'curriculum' => $courses->mapWithKeys(fn (Course $c) => [$c->slug => [
                // خطوات كل وحدة: الدروس والمهام مع بعض بالترتيب. آخر خانة: l درس، t مهمة
                'curr' => $c->modules->map(fn ($m) => ['id' => $m->id, 't' => $m->title, 'les' => $m->lessons->map(fn ($l) => ['sort' => $l->sort, 'k' => 0, 'row' => [$l->title, $l->type, (string) $l->duration, $l->is_free ? 1 : 0, $l->id, (string) $l->video_url, (string) $l->description, $l->attachment ? Storage::disk('public')->url($l->attachment) : '', 'l', $l->starts_at?->format('Y-m-d\TH:i') ?? '', (string) $l->location, $l->attachment ? basename($l->attachment) : '']])
                    ->concat($m->tasks->map(fn ($t) => ['sort' => $t->sort, 'k' => 1, 'row' => [$t->title, 'task', $t->due_date ? 'التسليم '.self::date($t->due_date) : '', 0, $t->id, '', (string) $t->instructions, $t->attachment ? Storage::disk('public')->url($t->attachment) : '', 't', $t->kindLabel(), $t->lesson_id ? 1 : 0]]))
                    ->sortBy([['sort', 'asc'], ['k', 'asc']])->pluck('row')->values()->all()])->all(),
                'tasks' => $c->tasks->map(fn ($t) => [
                    'id' => $t->id, 't' => $t->title, 'd' => (string) $t->instructions, 'due' => $t->due_date ? self::date($t->due_date) : 'بدون موعد', 'dueRaw' => $t->due_date?->format('Y-m-d') ?? '',
                    'grade' => $t->max_grade, 'how' => $t->kind(), 'howT' => $t->kindLabel(), 'late' => $t->allow_late,
                    'pos' => $t->lesson_id ? 'l'.$t->lesson_id : ($t->course_module_id ? 'm'.$t->course_module_id : ''), 'lt' => (string) $t->lesson?->title,
                    'tl' => $t->time_limit, 'sa' => $t->show_answers,
                    'qs' => $t->questions->map(fn ($q) => ['id' => $q->id, 'type' => $q->type, 'text' => $q->text, 'options' => $q->options ?? [], 'correct' => $q->correct ?? [], 'points' => $q->points])->all(), 'sub' => $t->submissions->whereNotNull('submitted_at')->count(), 'of' => (int) $c->stu,
                    'file' => $t->attachment ? Storage::disk('public')->url($t->attachment) : '',
                    'm' => (int) $t->course_module_id, 'mt' => (string) $c->modules->firstWhere('id', $t->course_module_id)?->title,
                    'subs' => $t->submissions->whereNotNull('submitted_at')->sortByDesc('submitted_at')->values()->map(fn ($sb) => [
                        'id' => $sb->id, 'n' => $sb->enrollment?->name ?? '—', 'w' => self::ago($sb->submitted_at), 'b' => (string) $sb->body,
                        'f' => $sb->file ? route('admin.submission', $sb) : '', 'fn' => (string) $sb->file_name, 'ln' => (string) $sb->link,
                        'auto' => $sb->auto_score, 'qa' => $t->isQuiz() ? Quiz::review($t, $sb) : [],
                        'g' => $sb->grade, 'fb' => (string) $sb->feedback, 'ok' => $sb->graded_at ? 1 : 0,
                    ])->all(),
                ])->all(),
                'files' => $c->files->map(fn ($f) => [$f->name, $f->ext, self::size($f->size), $f->id, Storage::disk('public')->url($f->path)])->all(),
            ]])->all(),
            'students' => $students->map(fn (Enrollment $e) => [
                'id' => $e->code(), 'eid' => $e->id, 'n' => $e->name, 'ph' => (string) $e->phone, 'em' => (string) $e->email, 'c' => $e->course?->slug,
                'p' => $e->progress, 'pay' => $e->paymentStatus(), 'st' => $e->status, 'j' => self::date($e->created_at),
            ])->all(),
            'requests' => $enrollments->where('status', 'pending')->values()->map(fn (Enrollment $e) => [
                'eid' => $e->id, 'n' => $e->name, 'ph' => (string) $e->phone, 'c' => $e->course?->slug, 'when' => self::ago($e->created_at), 'note' => (string) ($e->note ?: ($e->email ?: '')),
                'rc' => $e->receipt ? route('admin.receipt', $e) : '', 'rcn' => (string) $e->receipt_name,
            ])->all(),
            'payments' => $payments->map(fn (Payment $p) => [
                'id' => $p->invoice_no, 'db' => $p->id, 's' => $p->payer_name, 'c' => $p->course?->slug, 'a' => $p->amount, 'm' => $p->method ?: '—',
                'd' => self::date($p->paid_at ?? $p->due_date ?? $p->created_at), 'st' => $p->status,
            ])->all(),
            'certs' => Certificate::with('course')->latest('id')->get()->map(fn ($c) => [
                'db' => $c->id, 'no' => $c->number ?: '—', 's' => $c->student_name, 'c' => $c->course?->slug, 'd' => $c->issued_at ? self::date($c->issued_at) : 'جاهزة للإصدار', 'v' => $c->issued_at ? 1 : 0,
            ])->all(),
            'msgs' => ContactMessage::latest('id')->limit(200)->get()->map(fn ($m) => [
                'db' => $m->id, 'n' => $m->name, 'f' => $m->source, 's' => $m->subject ?: 'بدون موضوع', 'b' => $m->body, 'w' => self::ago($m->created_at), 'nw' => $m->read_at ? 0 : 1,
                'ct' => trim(($m->phone ?? '').' '.($m->email ?? '')), 'r' => (string) $m->reply,
            ])->all(),
            'admins' => Admin::orderBy('id')->get()->map(fn ($a) => ['n' => $a->name, 'e' => $a->email, 'r' => $a->role, 'ini' => self::initials($a->name)])->all(),
            'notes' => $notes,
            'stats' => [
                'students' => $students->count(),
                'studentsNew' => $students->where('created_at', '>=', $thisMonth)->count(),
                'active' => $byStatus['active'] ?? 0,
                'graduated' => $byStatus['graduated'] ?? 0,
                'pending' => $pending,
                'suspended' => $byStatus['suspended'] ?? 0,
                'revMonth' => $revThis,
                'revGrowth' => $revPrev ? (int) round(($revThis / $revPrev - 1) * 100) : null,
                'enrMonth' => $enr[11] ?? 0,
                'enrGrowth' => ($enr[10] ?? 0) ? (int) round((($enr[11] ?? 0) / $enr[10] - 1) * 100) : null,
                'due' => (int) $payments->where('status', 'due')->sum('amount'),
                'late' => (int) $payments->where('status', 'late')->sum('amount'),
                'collected' => (int) $payments->where('status', 'paid')->sum('amount'),
                'invMonth' => $payments->where('created_at', '>=', $thisMonth)->count(),
            ],
            'months' => $months->map(fn ($m) => self::AR_MONTHS[$m->month - 1])->all(),
            'rev' => $rev,
            'enr' => $enr,
            'revW' => $week->map(fn ($d) => [self::AR_DAYS[$d->dayOfWeek], (int) $paid->filter(fn ($p) => $p->paid_at->isSameDay($d))->sum('amount')])->all(),
            'methods' => $methods->map(fn ($n, $m) => [$m, (int) round($n / $methodTotal * 100)])->values()->all(),
            'content' => SiteContent::draft(),
            'contentDirty' => SiteContent::isDirty(),
            'contentMeta' => ($meta = SiteContent::meta()) ? 'آخر نشر: '.self::date($meta['at']).'، '.CarbonImmutable::parse($meta['at'])->timezone(config('app.timezone'))->format('g:i').' بواسطة '.$meta['by'] : 'ما انتشرت أي تغييرات من اللوحة لسا',
            'academy' => SiteContent::academy(),
        ];
    }

    private static function agoOr($d): string
    {
        return $d ? self::ago($d) : '';
    }

    public static function initials(string $name): string
    {
        $words = preg_split('/\s+/u', trim(preg_replace('/^(أ\.|د\.|م\.)\s*/u', '', $name)));

        return implode('', array_map(fn ($w) => mb_substr($w, 0, 1), array_slice($words, 0, 2)));
    }

    public static function size(int $bytes): string
    {
        return $bytes >= 1048576 ? round($bytes / 1048576, 1).' MB' : max(1, (int) round($bytes / 1024)).' KB';
    }
}
