<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Trainer;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * حسابات المدرّبين (guard: trainer): الدخول، تعيين كلمة السر من رابط الإيميل، نسيان كلمة السر، وصفحة المدرّب.
 * الإدارة بتضيف المدرّب بإيميله من لوحة الإدارة وبيوصله رابط تعيين كلمة السر.
 */
class TrainerController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.trainer.login');
    }

    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string'], [
            'email.required' => __('البريد الإلكتروني غير صحيح'), 'email.email' => __('البريد الإلكتروني غير صحيح'), 'password.required' => __('اكتب كلمة السر'),
        ]);

        if (! Auth::guard('trainer')->attempt($data, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => __('البريد أو كلمة السر غلط')]);
        }
        $request->session()->regenerate();
        // الرابط المحفوظ قبل الدخول، بس لو تابع لصفحات المدرّب
        $to = $request->session()->pull('url.intended');
        if (! $to || ! str_starts_with(ltrim((string) parse_url($to, PHP_URL_PATH), '/'), 'trainer')) {
            $to = route('trainer');
        }

        return $this->done($request, $to);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('trainer')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('trainer.login');
    }

    public function showForgot(): View
    {
        return view('pages.trainer.forgot');
    }

    /** «نسيت كلمة السر»: بنبعت الرابط لو الإيميل لمدرّب، وبنرد نفس الرد بكل الأحوال */
    public function sendForgot(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate(['email' => 'required|email'], ['email.*' => __('البريد الإلكتروني غير صحيح')]);
        try {
            Password::broker('trainers')->sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);
        }

        return $this->done($request, null, __('لو البريد مسجّل لمدرّب عندنا، بيوصلك رابط تعيين كلمة السر خلال دقائق.'));
    }

    public function showPassword(Request $request, string $token): View
    {
        return view('pages.trainer.password', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    /** تعيين كلمة السر من رابط الإيميل (دعوة أو نسيان)، وبعدها بيدخل مباشرة */
    public function setPassword(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->mixedCase()->numbers()],
        ], [
            'email.*' => __('البريد الإلكتروني غير صحيح'),
            'password.confirmed' => __('كلمتا السر مش متطابقتين'),
            'password.*' => __('8 أحرف فأكثر، فيها حرف كبير وصغير ورقم'),
        ]);

        $trainer = null;
        $status = Password::broker('trainers')->reset($request->only('email', 'password', 'password_confirmation', 'token'), function (Trainer $t, string $password) use (&$trainer) {
            $t->forceFill(['password' => $password, 'remember_token' => Str::random(60), 'joined_at' => $t->joined_at ?? now()])->save();
            event(new PasswordReset($t));
            $trainer = $t;
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['password' => __('الرابط انتهت صلاحيته أو انستخدم من قبل. اطلب رابط جديد من «نسيت كلمة السر» أو من إدارة الأكاديمية.')]);
        }

        Auth::guard('trainer')->login($trainer);
        $request->session()->regenerate();

        return $this->done($request, route('trainer'));
    }

    public function home(Request $request): View
    {
        $trainer = $request->user('trainer');
        $courses = $trainer->courses()->with('category')->withCount([
            'enrollments as students' => fn ($q) => $q->whereIn('status', Enrollment::OPEN),
            'enrollments as pending' => fn ($q) => $q->where('status', 'pending'),
        ])->orderBy('sort')->get();

        return view('pages.trainer.home', compact('trainer', 'courses'));
    }

    private function done(Request $request, ?string $to, ?string $message = null): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(array_filter(['redirect' => $to, 'message' => $message]));
        }

        return $to ? redirect($to) : back()->with('status', $message);
    }
}
