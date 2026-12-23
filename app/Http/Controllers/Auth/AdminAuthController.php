<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** دخول وخروج الإدارة (guard: admin) */
class AdminAuthController extends Controller
{
    public function show(): View
    {
        return view('pages.admin.login');
    }

    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string'], [
            'email.required' => __('اكتب بريدك الإلكتروني.'), 'email.email' => __('البريد الإلكتروني مش مكتوب صح.'), 'password.required' => __('اكتب كلمة السر.'),
        ]);

        if (! Auth::guard('admin')->attempt($data, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => __('البريد أو كلمة السر غلط.')]);
        }

        $request->session()->regenerate();
        // الرابط المحفوظ قبل الدخول، بس لو تابع لنفس النوع (طالب أو إدارة)
        $to = $request->session()->pull('url.intended');
        $path = $to ? ltrim((string) parse_url($to, PHP_URL_PATH), '/') : '';
        if (! $to || ! (str_starts_with($path, 'admin'))) {
            $to = route('admin');
        }

        return $request->expectsJson() ? response()->json(['redirect' => $to]) : redirect($to);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
