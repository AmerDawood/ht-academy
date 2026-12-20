<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Course;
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
            'mods' => $c->modules->map(fn ($m) => [$m->title, $m->lessons->pluck('title')->all()])->all(),
        ];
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
