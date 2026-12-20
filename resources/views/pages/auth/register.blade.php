{{-- إنشاء حساب (واجهة فقط: resources/js/pages/register.js) --}}
<x-layouts.auth title="إنشاء حساب" page="register" heading="أنشئ حسابك" subheading="حساب واحد لكل دوراتك وشهاداتك."
    switch-text="عندك حساب؟" switch-label="سجّل الدخول" switch-route="login">
    <form class="form" id="rform" novalidate>
        <x-form.field for="rn" label="الاسم الكامل" icon="user"><input id="rn" autocomplete="name" placeholder="الاسم كما سيظهر على الشهادة"></x-form.field>
        <x-form.field for="rm" label="البريد الإلكتروني" icon="mail"><x-form.email-input id="rm" /></x-form.field>
        <x-form.field for="rp" label="رقم الجوال"><x-form.phone-input id="rp" /></x-form.field>
        <x-form.field for="rs" label="الصفة" :error="false"><x-form.select id="rs" :options="['طالب في تخصص صحي', 'خريج حديث', 'ممرض/ة', 'فني مختبر', 'عامل في المجال الصحي', 'أخرى']" /></x-form.field>

        <x-form.field for="rpw" label="كلمة السر" icon="lock" :error="false">
            <x-form.password-input id="rpw" autocomplete="new-password" placeholder="أنشئ كلمة سر" />
            <x-slot:after>
                <div class="meter" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                <ul class="rules"><li data-r="len">8 أحرف على الأقل</li><li data-r="up">حرف إنجليزي كبير</li><li data-r="lo">حرف إنجليزي صغير</li><li data-r="num">رقم واحد على الأقل</li></ul>
            </x-slot:after>
        </x-form.field>

        <x-form.agree id="ragree" />
        <x-button type="submit" id="rbtn" block style="min-height:54px;font-size:17px" disabled>إنشاء الحساب</x-button>
        <p class="hint">نسخة تجريبية: لا يتم إنشاء حساب فعلي ولا تُحفظ البيانات.</p>
    </form>

    <x-success-message id="rdone">
        <x-slot:title>أهلاً <span id="rdone-name"></span>، حسابك جاهز</x-slot:title>
        في النسخة النهائية بيوصلك رمز تأكيد على الجوال، وبعدها بتدخل لوحتك.
        <x-slot:actions><x-button :href="route('courses.index')" style="margin-top:16px">اختر دورتك الأولى</x-button></x-slot:actions>
    </x-success-message>
</x-layouts.auth>
