<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * الدورات اللي بتظهر بالموقع، من قاعدة البيانات (بتديرها لوحة الإدارة).
 * بترجع نفس شكل المصفوفة القديم (config/courses.php) عشان الواجهة والـ JavaScript ما يتغيّروا.
 * لو قاعدة البيانات مش جاهزة لسا (ما انعمل migrate)، بترجع للبيانات التجريبية بـ config/courses.php.
 */
class Courses
{
    public static function all(): array
    {
        try {
            $courses = Course::visible()->with(['category', 'modules.lessons', 'trainer'])->orderBy('sort')->orderBy('id')->get();
        } catch (Throwable) {
            return array_map(fn (array $c) => $c + ['online' => static::isOnline($c['mode'] ?? null)], config('courses.courses', []));
        }

        return $courses->map(fn (Course $c) => static::toArray($c))->all();
    }

    public static function toArray(Course $c): array
    {
        // بالإنجليزي: الاسم الإنجليزي للدورة، والاسم العربي بيصير هو السطر الصغير تحته. باقي النصوص من القاموس
        $en = Lang::isEn();

        return [
            'id' => $c->slug,
            't' => $en ? ((string) $c->title_en ?: Lang::t($c->title)) : $c->title,
            'en' => $en ? $c->title : (string) $c->title_en,
            'cat' => $c->category?->slug,
            'lvl' => Lang::t($c->level),
            'mode' => Lang::t($c->mode),
            'online' => static::isOnline($c->mode),
            'hours' => $c->hours,
            'weeks' => $c->weeks,
            'price' => $c->price,
            'img' => str_contains($c->image, '/') ? $c->imageUrl(false) : $c->image,
            'hot' => $c->featured_rank,
            'closed' => $c->status === 'closed' ? 1 : 0,
            'tr' => $c->trainer ? Lang::t($c->trainer->name) : null,
            'd' => Lang::t($c->description),
            'learn' => Lang::list($c->learn),
            'who' => Lang::list($c->audience),
            'req' => Lang::t($c->requirements),
            'mods' => $c->modules->map(fn ($m) => [Lang::t($m->title), $m->lessons->map(fn (Lesson $l) => static::lesson($l))->all()])->all(),
        ];
    }

    /**
     * درس بقائمة محتوى الدورة: العنوان والنوع والمدة. الدرس المجاني (معاينة) بيحمل كمان اللي بيلزم الزائر يفتحه:
     * رابط تشغيل الفيديو، نص الدرس المكتوب، أو رابط الملف.
     */
    private static function lesson(Lesson $l): array
    {
        $row = ['t' => Lang::t($l->title), 'ty' => $l->type, 'du' => Lang::t((string) $l->duration), 'free' => $l->is_free ? 1 : 0];
        if (! $l->is_free) {
            return $row;
        }
        $att = $l->attachment ? Storage::disk('public')->url($l->attachment) : null;
        $row['pv'] = match ($l->type) {
            'video' => ($e = Learning::embedUrl($l->video_url)) ? ['k' => 'embed', 'u' => $e]
                : (Learning::isDirectVideo($l->video_url) ? ['k' => 'video', 'u' => $l->video_url]
                : ($att && Learning::isDirectVideo($l->attachment) ? ['k' => 'video', 'u' => $att]
                : ($l->video_url ? ['k' => 'link', 'u' => $l->video_url] : null))),
            'text' => $l->description ? ['k' => 'text', 'b' => Lang::t($l->description)] : null,
            'file' => $att ? ['k' => 'file', 'u' => $att, 'b' => Lang::t($l->description)] : null,
            default => null,
        };
        if ($row['pv'] === null) {
            unset($row['pv']);
        }

        return $row;
    }

    /**
     * الدورة إلكترونية (أونلاين بالكامل)؟ قسم «التدريب العملي» بصفحة الدورة بيظهر بس للحضوري والمدمج.
     * بنقارن على قيمة النمط المحفوظة (عربي أو إنجليزي لو انحفظت من لوحة الإدارة بالإنجليزي).
     */
    public static function isOnline(?string $mode): bool
    {
        $m = mb_strtolower(trim((string) $mode));

        return in_array($m, ['أونلاين', 'اونلاين', 'إلكتروني', 'الكتروني', 'عن بعد', 'عن بُعد', 'online', 'e-learning'], true);
    }

    public static function find(string $id): ?array
    {
        return collect(static::all())->firstWhere('id', $id);
    }

    /**
     * حالة الطالب المسجّل دخوله بكل دورة قدّم عليها: [slug => pending|active|graduated|suspended].
     * الموقع بيعرض منها «تم التقديم، بانتظار الموافقة» بدل زر التسجيل.
     */
    public static function mine(): array
    {
        $user = auth('web')->user();
        if (! $user) {
            return [];
        }

        return $user->enrollments()->whereIn('status', ['pending', 'active', 'graduated', 'suspended'])
            ->with('course:id,slug')->orderBy('id')->get()
            ->filter(fn ($e) => $e->course)
            ->mapWithKeys(fn ($e) => [$e->course->slug => $e->status])->all();
    }

    public static function categories(): array
    {
        try {
            $cats = Category::orderBy('sort')->orderBy('id')->get(['slug', 'name']);
            if ($cats->isNotEmpty()) {
                return $cats->map(fn ($c) => ['id' => $c->slug, 't' => Lang::t($c->name)])->all();
            }
        } catch (Throwable) {
        }

        return Lang::deep(config('courses.categories', []));
    }

    /** البيانات اللي بتنمرر للـ JavaScript (resources/js/core/data.js) */
    public static function forFrontend(): array
    {
        $faq = SiteContent::section('faq');

        return [
            'categories' => static::categories(),
            'levels' => Lang::list(config('courses.levels', [])),
            'modes' => Lang::list(config('courses.modes', [])),
            'courses' => static::all(),
            'faq' => array_map(fn ($q) => [$q['t'], $q['s'] ?? ''], $faq['l']),
        ];
    }
}
