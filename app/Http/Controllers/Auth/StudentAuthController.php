<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/** تسجيل الطلاب ودخولهم (guard: web، جدول users) */
class StudentAuthController extends Controller
{
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string'], [
            'email.required' => __('البريد الإلكتروني غير صحيح'), 'email.email' => __('البريد الإلكتروني غير صحيح'), 'password.required' => __('اكتب كلمة السر'),
        ]);

        if (! Auth::attempt($data, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => __('البريد أو كلمة السر غلط')]);
        }

        $request->session()->regenerate();
        // الرابط المحفوظ قبل الدخول، بس لو تابع لنفس النوع (طالب أو إدارة)
        $to = $request->session()->pull('url.intended');
        $path = $to ? ltrim((string) parse_url($to, PHP_URL_PATH), '/') : '';
        if (! $to || str_starts_with($path, 'admin') || str_starts_with($path, 'trainer')) {
            $to = route('dashboard');
        }

        return $request->expectsJson() ? response()->json(['redirect' => $to]) : redirect($to);
    }

    public function register(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:120',
            'email' => 'required|email|max:190|unique:users,email',
            'phone' => 'required|string|min:8|max:30',
            'country' => 'required|string|max:60',
            'gender' => 'required|in:male,female',
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
        ], [
            'name.*' => __('اكتب الاسم الأول والعائلة على الأقل'), 'email.unique' => __('هذا البريد مسجّل من قبل، سجّل دخولك'), 'email.*' => __('البريد الإلكتروني غير صحيح'),
            'phone.*' => __('رقم الهاتف غير صحيح'), 'country.*' => __('اختر دولتك'), 'gender.*' => __('اختر الجنس'), 'password.*' => __('8 أحرف فأكثر، فيها حرف كبير وصغير ورقم'),
        ]);

        $user = User::create($data);
        // طلبات تسجيل بدورات انبعتت قبل إنشاء الحساب بنفس البريد بتنربط بالحساب
        Enrollment::whereNull('user_id')->where('email', $user->email)->update(['user_id' => $user->id]);
        Auth::login($user, true);
        $request->session()->regenerate();

        return $request->expectsJson() ? response()->json(['redirect' => route('dashboard'), 'name' => $user->name]) : redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
