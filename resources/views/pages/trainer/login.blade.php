{{-- دخول المدرّب: بريد + كلمة سر (resources/js/pages/trainer.js) --}}
<x-layouts.auth :title="__('دخول المدرّبين')" page="trainer" :heading="__('دخول المدرّبين')" :subheading="__('ادخل ببريدك وكلمة السر اللي عيّنتها من رابط الدعوة.')"
    :switch-text="__('طالب؟')" :switch-label="__('دخول الطلاب')" switch-route="login">
    <form class="form" id="tlform" data-url="{{ route('trainer.login') }}" novalidate>
        <x-form.field for="tlm" :label="__('البريد الإلكتروني')" icon="mail"><x-form.email-input id="tlm" /></x-form.field>
        <x-form.field for="tlpw" :label="__('كلمة السر')" icon="lock">
            <x-slot:label-aside><a href="{{ route('trainer.forgot') }}">{{ __('نسيتها؟') }}</a></x-slot:label-aside>
            <x-form.password-input id="tlpw" />
        </x-form.field>
        <label class="agree"><input type="checkbox" id="tlrem" checked> {{ __('تذكّرني') }}</label>
        <x-button type="submit" block style="min-height:54px;font-size:17px">{{ __('تسجيل الدخول') }}</x-button>
    </form>
</x-layouts.auth>
