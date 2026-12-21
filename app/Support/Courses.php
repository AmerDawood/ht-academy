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
            return config('courses.courses', []);
        }

        return $courses->map(fn (Course $c) => static::toArray($c))->all();
    }

    public static function toArray(Course $c): array
    {
        return [
            'id' => $c->slug,
            't' => $c->title,
            'en' => (string) $c->title_en,
            'cat' => $c->category?->slug,
            'lvl' => $c->level,
            'mode' => $c->mode,
            'hours' => $c->hours,
            'weeks' => $c->weeks,
            'price' => $c->price,
            'img' => str_contains($c->image, '/') ? $c->imageUrl(false) : $c->image,
            'hot' => $c->featured_rank,
            'closed' => $c->status === 'closed' ? 1 : 0,
            'tr' => $c->trainer?->name,
            'd' => (string) $c->description,
            'learn' => $c->learn ?? [],
            'who' => $c->audience ?? [],
            'req' => (string) $c->requirements,
            'mods' => $c->modules->map(fn ($m) => [$m->title, $m->lessons->map(fn (Lesson $l) => static::lesson($l))->all()])->all(),
        ];
    }

    /**
     * درس بقائمة محتوى الدورة: العنوان والنوع والمدة. الدرس المجاني (معاينة) بيحمل كمان اللي بيلزم الزائر يفتحه:
     * رابط تشغيل الفيديو، نص الدرس المكتوب، أو رابط الملف.
     */
    private static function lesson(Lesson $l): array
    {
        $row = ['t' => $l->title, 'ty' => $l->type, 'du' => (string) $l->duration, 'free' => $l->is_free ? 1 : 0];
        if (! $l->is_free) {
            return $row;
        }
        $att = $l->attachment ? Storage::disk('public')->url($l->attachment) : null;
        $row['pv'] = match ($l->type) {
            'video' => ($e = Learning::embedUrl($l->video_url)) ? ['k' => 'embed', 'u' => $e]
                : (Learning::isDirectVideo($l->video_url) ? ['k' => 'video', 'u' => $l->video_url]
                : ($att && Learning::isDirectVideo($l->attachment) ? ['k' => 'video', 'u' => $att]
                : ($l->video_url ? ['k' => 'link', 'u' => $l->video_url] : null))),
            'text' => $l->description ? ['k' => 'text', 'b' => (string) $l->description] : null,
            'file' => $att ? ['k' => 'file', 'u' => $att, 'b' => (string) $l->description] : null,
            default => null,
        };
        if ($row['pv'] === null) {
            unset($row['pv']);
        }

        return $row;
    }

    public static function find(string $id): ?array
    {
        return collect(static::all())->firstWhere('id', $id);
    }

    public static function categories(): array
    {
        try {
            $cats = Category::orderBy('sort')->orderBy('id')->get(['slug', 'name']);
            if ($cats->isNotEmpty()) {
                return $cats->map(fn ($c) => ['id' => $c->slug, 't' => $c->name])->all();
            }
        } catch (Throwable) {
        }

        return config('courses.categories', []);
    }

    /** البيانات اللي بتنمرر للـ JavaScript (resources/js/core/data.js) */
    public static function forFrontend(): array
    {
        $faq = SiteContent::section('faq');

        return [
            'categories' => static::categories(),
            'levels' => config('courses.levels', []),
            'modes' => config('courses.modes', []),
            'courses' => static::all(),
            'faq' => array_map(fn ($q) => [$q['t'], $q['s'] ?? ''], $faq['l']),
        ];
    }
}
