<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TransformsRequest;

/**
 * الأرقام العربية (٠١٢٣ أو ۰۱۲۳) بالحقول الرقمية بتتحوّل لأرقام إنجليزية قبل التحقق،
 * عشان رقم جوال أو سعر أو علامة مكتوبة بالعربي ما ينرفض.
 * بنحوّل بس القيم اللي كلها أرقام ورموز (جوال، سعر، تاريخ، بريد...)، والنصوص العادية بتضل زي ما هي.
 */
class LatinDigits extends TransformsRequest
{
    private const SKIP = ['password', 'password_confirmation', 'current', '_token'];

    protected function transform($key, $value)
    {
        if (! is_string($value) || in_array($key, self::SKIP, true) || ! preg_match('/[\x{0660}-\x{0669}\x{06F0}-\x{06F9}]/u', $value)) {
            return $value;
        }
        $email = filter_var(self::latin($value), FILTER_VALIDATE_EMAIL) !== false;
        if (! $email && ! preg_match('/^[\s\d\x{0660}-\x{0669}\x{06F0}-\x{06F9}+\-.,:\/()٫٬]*$/u', $value)) {
            return $value;
        }

        return self::latin($value);
    }

    public static function latin(string $s): string
    {
        return strtr($s, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٫' => '.', '٬' => ',',
        ]);
    }
}
