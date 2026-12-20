{{-- تسجيل دخول الطالب: بريد + كلمة سر (واجهة فقط: resources/js/pages/login.js) --}}
<x-layouts.auth title="تسجيل الدخول" page="login" heading="أهلاً بعودتك" subheading="سجّل دخولك وكمّل دورتك."
    switch-text="جديد؟" switch-label="أنشئ حسابًا" switch-route="register">
    <form class="form" id="lform" novalidate>
        <x-form.field for="lm" label="البريد الإلكتروني" icon="mail"><x-form.email-input id="lm" /></x-form.field>
        <x-form.field for="lpw" label="كلمة السر" icon="lock">
            <x-slot:label-aside><a href="#" id="forgot">نسيتها؟</a></x-slot:label-aside>
            <x-form.password-input id="lpw" />
        </x-form.field>
        <label class="agree"><input type="checkbox" id="lrem" checked> تذكّرني</label>
        <x-button type="submit" block style="min-height:54px;font-size:17px">تسجيل الدخول</x-button>
    </form>

    <x-success-message id="ldone" title="تم الدخول">
        <x-slot:actions><x-button :href="route('dashboard')" style="margin-top:16px">افتح لوحتك</x-button></x-slot:actions>
    </x-success-message>
</x-layouts.auth>
