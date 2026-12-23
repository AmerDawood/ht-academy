<?php

namespace App\Support;

use App\Models\Course;

/**
 * مساعدات اللغتين (عربي/إنجليزي).
 * النصوص مكتوبة بالعربي بالكود، والترجمة الإنجليزية بـ lang/en.json (المفتاح = النص العربي).
 * نصوص الـ JavaScript ترجمتها بـ resources/js/i18n/en.json.
 */
class Lang
{
    public static function current(): string
    {
        return app()->getLocale();
    }

    public static function isEn(): bool
    {
        return app()->getLocale() === 'en';
    }

    public static function dir(): string
    {
        return static::isEn() ? 'ltr' : 'rtl';
    }

    /** اللغة الثانية لزر التبديل: [الرمز, الاسم] */
    public static function other(): array
    {
        $other = static::isEn() ? 'ar' : 'en';

        return [$other, config('app.locales')[$other] ?? $other];
    }

    /**
     * نص من قاعدة البيانات أو الإعدادات (اسم دورة، وصف، محتوى الموقع...).
     * بالإنجليزي: الترجمة لو موجودة بالقاموس، وإلا النص زي ما كتبته الإدارة.
     */
    public static function t(?string $text): string
    {
        $text = (string) $text;
        if ($text === '' || ! static::isEn()) {
            return $text;
        }
        $line = __($text);

        return is_string($line) ? $line : $text;
    }

    /** اسم الدورة حسب اللغة: الإنجليزي (title_en) بالإنجليزي لو موجود */
    public static function title(?Course $course): string
    {
        if (! $course) {
            return '';
        }

        return static::isEn() ? ((string) $course->title_en ?: static::t($course->title)) : (string) $course->title;
    }

    /** نفس t() لكل عناصر مصفوفة نصوص (مثلًا «شو رح تتعلم») */
    public static function list(?array $items): array
    {
        return array_map(fn ($i) => is_string($i) ? static::t($i) : $i, $items ?? []);
    }

    /**
     * يترجم كل النصوص بمصفوفة (والمفاتيح النصية كمان، مثل عناوين أعمدة الفوتر).
     * $skip: مفاتيح قيمها بتضل زي ما هي (روابط، أيقونات، صور...).
     */
    public static function deep(mixed $value, array $skip = ['tag', 'img', 'ic', 'icon', 'url', 'route', 'hash', 'id']): mixed
    {
        if (! static::isEn()) {
            return $value;
        }
        if (is_string($value)) {
            return static::t($value);
        }
        if (! is_array($value)) {
            return $value;
        }
        $out = [];
        foreach ($value as $k => $v) {
            $key = is_string($k) && preg_match('/\p{Arabic}/u', $k) ? static::t($k) : $k;
            $out[$key] = is_string($k) && in_array($k, $skip, true) ? $v : static::deep($v, $skip);
        }

        return $out;
    }

    /** خيارات قائمة: القيمة بتضل بالعربي (هيك بتنحفظ) والنص الظاهر مترجم */
    public static function options(array $values): array
    {
        return collect($values)->mapWithKeys(fn ($v) => [$v => static::t($v)])->all();
    }
}
