<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\TaskSubmission;
use App\Support\StudentData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** لوحة الطالب (/dashboard) وكل اللي بيعمله منها: التقديم على دورة، الدعم، بياناته، الإشعارات */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.student.dashboard', ['d' => StudentData::for($request->user())]);
    }

    /** تقديم طلب تسجيل بدورة من اللوحة (بيصير طلب بانتظار موافقة الإدارة) */
    public function apply(Request $request): JsonResponse
    {
        $data = $request->validate(['course' => 'required|string', 'note' => 'nullable|string|max:1000', 'receipt' => Enrollment::RECEIPT_RULE], array_map('__', Enrollment::RECEIPT_MESSAGES));
        $user = $request->user();
        $course = Course::visible()->where('slug', $data['course'])->first();
        abort_unless($course, 422, __('الدورة مش متاحة'));
        abort_if($course->status === 'closed', 422, __('التسجيل بهالدورة مغلق حاليًا'));

        $current = $user->enrollments()->where('course_id', $course->id)->whereIn('status', ['pending', 'active', 'graduated', 'suspended'])->first();
        abort_if($current, 422, $current?->status === 'pending' ? __('قدّمت على هالدورة من قبل وطلبك قيد المراجعة') : __('أنت مسجّل بهالدورة من قبل'));

        Enrollment::create([
            'user_id' => $user->id, 'course_id' => $course->id, 'name' => $user->name, 'phone' => $user->phone, 'email' => $user->email,
            'note' => isset($data['note']) && trim($data['note']) !== '' ? 'ملاحظات: '.trim($data['note']) : null, 'status' => 'pending',
        ] + Enrollment::storeReceipt($request->file('receipt')));

        return response()->json(['ok' => true]);
    }

    /** إلغاء طلب لسا قيد المراجعة */
    public function cancel(Request $request, Enrollment $enrollment): JsonResponse
    {
        abort_unless($enrollment->user_id === $request->user()->id, 404);
        abort_unless($enrollment->status === 'pending', 422, __('الطلب انحسم من قبل'));
        if ($enrollment->receipt) {
            Storage::disk('local')->delete($enrollment->receipt);
        }
        $enrollment->delete();

        return response()->json(['ok' => true]);
    }

    /** رسالة للأكاديمية من اللوحة (بتوصل لرسائل لوحة الإدارة) */
    public function support(Request $request): JsonResponse
    {
        $data = $request->validate(['topic' => 'required|string|max:60', 'course' => 'nullable|string|max:190', 'body' => 'required|string|min:10|max:5000'],
            ['body.*' => __('اكتب رسالتك (10 أحرف على الأقل)')]);
        $user = $request->user();

        ContactMessage::create([
            'user_id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'phone' => $user->phone,
            'subject' => $data['topic'].(! empty($data['course']) ? ' · '.$data['course'] : ''), 'body' => $data['body'], 'source' => 'طالب',
        ]);

        return response()->json(['ok' => true]);
    }

    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|min:3|max:120',
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'required|string|min:8|max:30',
            'country' => 'nullable|string|max:60',
        ], ['name.*' => __('اكتب الاسم الأول والعائلة على الأقل'), 'email.unique' => __('هذا البريد مستخدم بحساب ثاني'), 'email.*' => __('البريد الإلكتروني غير صحيح'), 'phone.*' => __('رقم الهاتف غير صحيح')]);

        $user->update($data);
        // الطلبات اللي لسا قيد المراجعة بتاخد البيانات الجديدة
        $user->enrollments()->where('status', 'pending')->update(['name' => $user->name, 'phone' => $user->phone, 'email' => $user->email]);

        return response()->json(['ok' => true, 'name' => $user->name]);
    }

    public function password(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], ['current.required' => __('اكتب كلمة السر الحالية'), 'password.confirmed' => __('التأكيد مش مطابق'), 'password.*' => __('8 أحرف فأكثر، فيها حرف كبير وصغير ورقم')]);

        $user = $request->user();
        if (! Hash::check($data['current'], $user->password)) {
            return response()->json(['message' => __('كلمة السر الحالية غلط'), 'errors' => ['current' => [__('كلمة السر الحالية غلط')]]], 422);
        }
        $user->update(['password' => $data['password']]);

        return response()->json(['ok' => true]);
    }

    /** أول دخول لحساب انعمل من طلب تسجيل: كلمة سر جديدة بدون الحالية */
    public function setPassword(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->must_set_password, 403);
        $data = $request->validate(['password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()]],
            ['password.confirmed' => __('التأكيد مش مطابق'), 'password.*' => __('8 أحرف فأكثر، فيها حرف كبير وصغير ورقم')]);
        $user->forceFill(['password' => $data['password'], 'must_set_password' => false])->save();

        return response()->json(['ok' => true]);
    }

    public function notesSeen(Request $request): JsonResponse
    {
        $request->user()->forceFill(['notes_seen_at' => now()])->save();

        return response()->json(['ok' => true]);
    }

    /** الشهادة الصادرة للطالب (صفحة قابلة للطباعة) */
    public function certificate(Request $request, Certificate $certificate): View
    {
        $e = $certificate->enrollment;
        abort_unless($e && $e->user_id === $request->user()->id && $certificate->issued_at, 404);

        return view('pages.student.certificate', ['certificate' => $certificate->load('course')]);
    }

    /** إشعار الدفع اللي رفعه الطالب مع طلب التسجيل (هو بس بيشوفه) */
    public function receipt(Request $request, Enrollment $enrollment): StreamedResponse
    {
        abort_unless($enrollment->user_id === $request->user()->id && $enrollment->receipt && Storage::disk('local')->exists($enrollment->receipt), 404);

        return Storage::disk('local')->response($enrollment->receipt, $enrollment->receipt_name ?: basename($enrollment->receipt));
    }

    /** ملف سلّمه الطالب بمهمة (محفوظ على القرص الخاص) */
    public function submissionFile(Request $request, TaskSubmission $submission): StreamedResponse
    {
        abort_unless($submission->file && $submission->enrollment?->user_id === $request->user()->id, 404);

        return Storage::disk('local')->download($submission->file, $submission->file_name ?: basename($submission->file));
    }
}
