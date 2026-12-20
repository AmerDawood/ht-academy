{{-- تسجيل الدخول (واجهة فقط: resources/js/pages/login.js) --}}
<x-layouts.auth title="تسجيل الدخول" page="login" heading="أهلاً بعودتك" subheading="سجّل الدخول وتابع من حيث توقفت."
    switch-text="جديد في الأكاديمية؟" switch-label="أنشئ حسابًا" switch-route="register">
    <form class="form" id="lform" novalidate>
        <div class="seg" role="tablist">
            <button type="button" data-via="phone" aria-selected="true">رقم الجوال</button>
            <button type="button" data-via="mail" aria-selected="false">البريد الإلكتروني</button>
        </div>

        <x-form.field id="w-phone" for="lp" label="رقم الجوال"><x-form.phone-input id="lp" /></x-form.field>
        <x-form.field id="w-mail" for="lm" label="البريد الإلكتروني" icon="mail" hidden><x-form.email-input id="lm" /></x-form.field>

        <x-form.field for="lpw" label="كلمة السر" icon="lock">
            <x-slot:label-aside><a href="#" id="forgot">نسيت كلمة السر؟</a></x-slot:label-aside>
            <x-form.password-input id="lpw" />
        </x-form.field>

        <label class="agree"><input type="checkbox" id="lrem" checked> تذكّرني على هذا الجهاز</label>
        <x-button type="submit" block style="min-height:54px;font-size:17px">تسجيل الدخول</x-button>
        <div class="or">أو</div>
        <x-button variant="o" :href="route('enroll')" block>سجّل في دورة بدون حساب</x-button>
        <p class="hint">نسخة تجريبية: الدخول لا يتصل بنظام فعلي بعد.</p>
    </form>

    <x-success-message id="ldone" title="تم التحقق من البيانات">
        في النسخة النهائية بتنتقل مباشرة للوحة الطالب.
        <x-slot:actions><x-button :href="route('home').'#dashboard'" style="margin-top:16px">شوف شكل لوحة الطالب</x-button></x-slot:actions>
    </x-success-message>
</x-layouts.auth>
