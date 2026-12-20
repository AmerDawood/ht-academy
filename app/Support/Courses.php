<?php

namespace App\Support;

/**
 * قراءة بيانات الدورات التجريبية من config/courses.php.
 * لما تنضاف قاعدة البيانات، بيتبدل هذا الكلاس بـ Model.
 */
class Courses
{
    public static function all(): array
    {
        return config('courses.courses', []);
    }

    public static function find(string $id): ?array
    {
        return collect(static::all())->firstWhere('id', $id);
    }

    /** البيانات اللي بتنمرر للـ JavaScript (resources/js/core/data.js) */
    public static function forFrontend(): array
    {
        return [
            'categories' => config('courses.categories', []),
            'levels' => config('courses.levels', []),
            'modes' => config('courses.modes', []),
            'courses' => static::all(),
            'faq' => config('courses.faq', []),
        ];
    }
}
