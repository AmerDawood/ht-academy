{{-- إنشاء حساب طالب (واجهة فقط: resources/js/pages/register.js) --}}
<x-layouts.auth :title="__('إنشاء حساب')" page="register" :heading="__('أنشئ حسابك')" :subheading="__('دقيقة وبتكون جاهز.')"
    :switch-text="__('عندك حساب؟')" :switch-label="__('سجّل الدخول')" switch-route="login">
    <form class="form" id="rform" novalidate>
        <x-form.field for="rn" :label="__('الاسم الكامل')" icon="user"><input id="rn" autocomplete="name" placeholder="{{ __('كما سيظهر على الشهادة') }}"></x-form.field>
        <x-form.field for="rm" :label="__('البريد الإلكتروني')" icon="mail"><x-form.email-input id="rm" /></x-form.field>
        <x-form.field for="rp" :label="__('رقم الهاتف')"><x-form.phone-input id="rp" /></x-form.field>
        <div class="two">
            <x-form.field for="rc" :label="__('الدولة')"><x-form.select id="rc" autocomplete="country-name" :placeholder="__('اختر دولتك')" :options="\App\Support\Lang::options(config('academy.countries'))" /></x-form.field>
            <x-form.gender id="rg" />
        </div>
        <x-form.field for="rpw" :label="__('كلمة السر')" icon="lock">
            <x-form.password-input id="rpw" autocomplete="new-password" :placeholder="__('أنشئ كلمة سر')" />
            <x-slot:after>
                <div class="meter" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
                <p class="hint">{{ __('8 أحرف فأكثر، فيها حرف كبير وصغير ورقم.') }}</p>
            </x-slot:after>
        </x-form.field>
        <x-form.agree id="ragree" />
        <div class="err" id="ragree-e"></div>
        <x-button type="submit" id="rbtn" block style="min-height:54px;font-size:17px">{{ __('إنشاء الحساب') }}</x-button>
    </form>

    {{-- بعد إنشاء الحساب: نافذة ترحيب، وبعدها بننقله على لوحة الطالب --}}
    <div class="reg-mdl" id="rmdl" role="dialog" aria-modal="true" aria-labelledby="rdone-t" hidden>
        <x-success-message id="rdone" class="on reg-box">
            <x-slot:title><span id="rdone-t">{{ __('أهلاً') }} <span id="rdone-name"></span>{{ __('، حسابك جاهز') }}</span></x-slot:title>
            {{ __('بننقلك هلأ على لوحتك، ومنها بتختار دورتك الأولى.') }}
            <x-slot:actions><x-button :href="route('dashboard')" id="rgo" style="margin-top:16px">{{ __('ادخل لوحتك') }}</x-button><span class="reg-bar" aria-hidden="true"><i></i></span></x-slot:actions>
        </x-success-message>
    </div>
</x-layouts.auth>
