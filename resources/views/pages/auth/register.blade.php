{{-- إنشاء حساب طالب (واجهة فقط: resources/js/pages/register.js) --}}
<x-layouts.auth title="إنشاء حساب" page="register" heading="أنشئ حسابك" subheading="دقيقة وبتكون جاهز."
    switch-text="عندك حساب؟" switch-label="سجّل الدخول" switch-route="login">
    <form class="form" id="rform" novalidate>
        <x-form.field for="rn" label="الاسم الكامل" icon="user"><input id="rn" autocomplete="name" placeholder="كما سيظهر على الشهادة"></x-form.field>
        <div class="two">
            <x-form.field for="rm" label="البريد الإلكتروني" icon="mail"><x-form.email-input id="rm" /></x-form.field>
            <x-form.field for="rp" label="رقم الهاتف"><x-form.phone-input id="rp" /></x-form.field>
        </div>
        <div class="two">
            <x-form.field for="rc" label="الدولة"><x-form.select id="rc" autocomplete="country-name" placeholder="اختر دولتك" :options="config('academy.countries')" /></x-form.field>
            <x-form.gender id="rg" />
        </div>
        <x-form.field for="rpw" label="كلمة السر" icon="lock">
            <x-form.password-input id="rpw" autocomplete="new-password" placeholder="أنشئ كلمة سر" />
            <x-slot:after>
                <div class="meter" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                <p class="hint">8 أحرف فأكثر، فيها حرف كبير وصغير ورقم.</p>
            </x-slot:after>
        </x-form.field>
        <x-form.agree id="ragree" />
        <div class="err" id="ragree-e"></div>
        <x-button type="submit" id="rbtn" block style="min-height:54px;font-size:17px">إنشاء الحساب</x-button>
    </form>

    <x-success-message id="rdone">
        <x-slot:title>أهلاً <span id="rdone-name"></span>، حسابك جاهز</x-slot:title>
        <x-slot:actions><x-button :href="route('courses.index')" style="margin-top:16px">اختر دورتك الأولى</x-button></x-slot:actions>
    </x-success-message>
</x-layouts.auth>
