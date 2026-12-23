<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** نماذج الموقع العامة: التسجيل في دورة (بيصير طلب بلوحة الإدارة) وتواصل معنا (بيصير رسالة) */
class FormController extends Controller
{
    public function enroll(Request $request): JsonResponse
    {
        $data = $request->validate([
            'course' => 'required|string', 'name' => 'required|string|min:3|max:120', 'phone' => 'required|string|min:8|max:30',
            // الزائر بيصير إله حساب بهالبريد، فبيلزم
            'email' => [$request->user('web') ? 'nullable' : 'required', 'email', 'max:190'], 'qualification' => 'nullable|string|max:120', 'mode' => 'nullable|string|max:30',
            'cohort' => 'nullable|string|max:120', 'note' => 'nullable|string|max:2000', 'receipt' => Enrollment::RECEIPT_RULE,
        ], ['name.*' => __('اكتب الاسم الأول والعائلة على الأقل'), 'phone.*' => __('رقم الجوال غير صحيح'), 'email.required' => __('اكتب بريدك الإلكتروني، عليه بينعمل حسابك'), 'email.*' => __('البريد الإلكتروني غير صحيح')] + array_map('__', Enrollment::RECEIPT_MESSAGES));

        $course = Course::visible()->where('slug', $data['course'])->first();
        abort_unless($course, 422, __('الدورة مش متاحة'));
        abort_if($course->status === 'closed', 422, __('التسجيل بهالدورة مغلق حاليًا'));

        $user = $request->user('web');
        // زائر: بنعمل له حساب ببياناته وبندخّله للوحته، وهناك بيعمل كلمة سر (إجباري)
        $created = false;
        if (! $user) {
            if (User::where('email', $data['email'])->exists()) {
                throw ValidationException::withMessages(['email' => __('هذا البريد إله حساب عندنا. سجّل دخولك وقدّم على الدورة من لوحتك.')]);
            }
        }
        if ($user) {
            $current = $user->enrollments()->where('course_id', $course->id)->whereIn('status', ['pending', 'active', 'graduated', 'suspended'])->first();
            abort_if($current, 422, $current?->status === 'pending' ? __('قدّمت على هالدورة من قبل وطلبك قيد المراجعة') : __('أنت مسجّل بهالدورة من قبل'));
        }
        $note = collect(['المؤهل' => $data['qualification'] ?? null, 'النمط' => $data['mode'] ?? null, 'الدفعة' => $data['cohort'] ?? null, 'ملاحظات' => $data['note'] ?? null])
            ->filter()->map(fn ($v, $k) => "{$k}: {$v}")->implode(' · ');

        if (! $user) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'], 'password' => Str::password(32), 'must_set_password' => true]);
            Auth::guard('web')->login($user, true);
            $request->session()->regenerate();
            $created = true;
        }

        Enrollment::create([
            'user_id' => $user?->id, 'course_id' => $course->id, 'name' => $data['name'], 'phone' => $data['phone'],
            'email' => $data['email'] ?? $user?->email, 'note' => $note ?: null, 'status' => 'pending',
        ] + Enrollment::storeReceipt($request->file('receipt')));

        return response()->json(['ok' => true, 'redirect' => route('dashboard'), 'account' => $created]);
    }

    public function contact(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:120', 'phone' => 'required|string|min:8|max:30', 'email' => 'nullable|email|max:190',
            'subject' => 'nullable|string|max:190', 'body' => 'required|string|min:10|max:5000',
        ], ['name.*' => __('اكتب اسمك الكامل'), 'phone.*' => __('رقم الجوال غير صحيح'), 'email.*' => __('البريد الإلكتروني غير صحيح'), 'body.*' => __('اكتب رسالتك (10 أحرف على الأقل)')]);

        ContactMessage::create($data + ['source' => $request->user('web') ? 'طالب' : 'نموذج تواصل معنا']);

        return response()->json(['ok' => true]);
    }
}
