<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function login(): View
    {
        return view('pages.auth.login');
    }

    public function register(): View
    {
        return view('pages.auth.register');
    }

    public function terms(): View
    {
        return view('pages.legal.terms');
    }

    public function privacy(): View
    {
        return view('pages.legal.privacy');
    }

    /** زر اللغة: عربي / English. بيحفظ الاختيار (جلسة + كوكي سنين) وبيرجع لنفس الصفحة */
    public function language(string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, config('app.locales')), 404);
        session(['locale' => $locale]);
        $back = url()->previous();
        if (! str_starts_with($back, url('/')) || str_contains($back, '/lang/')) {
            $back = url('/');
        }

        return redirect($back)->withCookie(cookie()->forever('lang', $locale));
    }
}
