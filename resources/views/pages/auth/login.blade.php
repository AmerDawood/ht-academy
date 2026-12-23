{{-- تسجيل دخول الطالب: بريد + كلمة سر (واجهة فقط: resources/js/pages/login.js) --}}
<x-layouts.auth :title="__('تسجيل الدخول')" page="login" :heading="__('أهلاً بعودتك')" :subheading="__('سجّل دخولك وكمّل دورتك.')"
    :switch-text="__('جديد؟')" :switch-label="__('أنشئ حسابًا')" switch-route="register">
    <form class="form" id="lform" novalidate>
        <x-form.field for="lm" :label="__('البريد الإلكتروني')" icon="mail"><x-form.email-input id="lm" /></x-form.field>
        <x-form.field for="lpw" :label="__('كلمة السر')" icon="lock">
            <x-slot:label-aside><a href="#" id="forgot">{{ __('نسيتها؟') }}</a></x-slot:label-aside>
            <x-form.password-input id="lpw" />
        </x-form.field>
        <label class="agree"><input type="checkbox" id="lrem" checked> {{ __('تذكّرني') }}</label>
        <x-button type="submit" block style="min-height:54px;font-size:17px">{{ __('تسجيل الدخول') }}</x-button>
    </form>

    <x-success-message id="ldone" :title="__('تم الدخول')">
        <x-slot:actions><x-button :href="route('dashboard')" style="margin-top:16px">{{ __('افتح لوحتك') }}</x-button></x-slot:actions>
    </x-success-message>
</x-layouts.auth>
