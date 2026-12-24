<?php

use App\Http\Middleware\LatinDigits;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // الزائر بيروح لصفحة الدخول المناسبة: الإدارة لـ /admin/login والمدرّبين لـ /trainer/login والطلاب لـ /login
        $middleware->redirectGuestsTo(fn (Request $request) => match (true) {
            $request->is('admin', 'admin/*') => route('admin.login'),
            $request->is('trainer', 'trainer/*') => route('trainer.login'),
            default => route('login'),
        });
        // الأرقام العربية بالحقول الرقمية بتصير إنجليزية قبل التحقق
        $middleware->web(append: [SetLocale::class, LatinDigits::class]);
        // كوكي اللغة مقروء بدون تشفير عشان الـ JavaScript والسيرفر يعرفوا اللغة
        $middleware->encryptCookies(except: ['lang']);
        $middleware->redirectUsersTo(fn (Request $request) => match (true) {
            $request->is('admin', 'admin/*') => route('admin'),
            $request->is('trainer', 'trainer/*') => route('trainer'),
            default => route('dashboard'),
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
