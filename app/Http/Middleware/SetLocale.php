<?php

namespace App\Http\Middleware;

use App\Support\Lang;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * لغة الصفحة: عربي (الافتراضي، من اليمين لليسار) أو إنجليزي (من اليسار لليمين).
 * الاختيار بينحفظ بالجلسة وبكوكي سنة (زر اللغة: route lang)، وممكن ?lang=en بالرابط.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locales = array_keys(config('app.locales', ['ar' => 'عربي']));
        $pick = $request->query('lang');
        $locale = in_array($pick, $locales, true) ? $pick : null;
        if ($locale && $request->hasSession()) {
            $request->session()->put('locale', $locale);
        }
        $locale ??= $request->hasSession() ? $request->session()->get('locale') : null;
        $locale ??= $request->cookie('lang');
        if (! in_array($locale, $locales, true)) {
            $locale = config('app.locale', 'ar');
        }
        app()->setLocale($locale);
        if ($locale === 'en') {
            // اسم الأكاديمية والقوائم والتواصل (config/academy.php) بالإنجليزي. الدول بتضل بالعربي لأنها قيم بتنحفظ
            config(['academy' => array_merge(Lang::deep(config('academy')), ['countries' => config('academy.countries')])]);
        }

        return $next($request);
    }
}
