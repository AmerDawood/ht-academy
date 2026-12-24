{{-- نسيت كلمة السر (مدرّب): بيوصله رابط تعيين كلمة سر جديدة (resources/js/pages/trainer.js) --}}
<x-layouts.auth :title="__('نسيت كلمة السر')" page="trainer" :heading="__('نسيت كلمة السر؟')" :subheading="__('اكتب بريدك كمدرّب ومنبعتلك رابط تعيّن منه كلمة سر جديدة.')"
    :switch-text="__('تذكّرتها؟')" :switch-label="__('دخول المدرّبين')" switch-route="trainer.login">
    <form class="form" id="tfform" data-url="{{ route('trainer.forgot') }}" novalidate>
        <x-form.field for="tfm" :label="__('البريد الإلكتروني')" icon="mail"><x-form.email-input id="tfm" /></x-form.field>
        <x-button type="submit" block style="min-height:54px;font-size:17px">{{ __('ابعت الرابط') }}</x-button>
    </form>
    <x-success-message id="tfdone" :title="__('تفقّد بريدك')"><span id="tfmsg"></span></x-success-message>
</x-layouts.auth>
