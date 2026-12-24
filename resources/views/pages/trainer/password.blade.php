{{-- تعيين كلمة السر من رابط الإيميل (دعوة المدرّب أو نسيان)، وبعدها بيدخل لصفحة المدرّب (resources/js/pages/trainer.js) --}}
<x-layouts.auth :title="__('تعيين كلمة السر')" page="trainer" :heading="__('عيّن كلمة السر')" :subheading="__('اختار كلمة سر لحسابك كمدرّب، وبعدها بتدخل مباشرة.')"
    :switch-text="__('عندك كلمة سر؟')" :switch-label="__('دخول المدرّبين')" switch-route="trainer.login">
    <form class="form" id="tpform" data-url="{{ route('trainer.password.set') }}" novalidate>
        <input type="hidden" id="tptok" value="{{ $token }}">
        <x-form.field for="tpm" :label="__('البريد الإلكتروني')" icon="mail"><x-form.email-input id="tpm" :value="$email" :readonly="$email !== ''" /></x-form.field>
        <x-form.field for="tppw" :label="__('كلمة السر الجديدة')" icon="lock"><x-form.password-input id="tppw" autocomplete="new-password" /></x-form.field>
        <x-form.field for="tppw2" :label="__('أعد كتابة كلمة السر')" icon="lock"><x-form.password-input id="tppw2" autocomplete="new-password" /></x-form.field>
        <p class="hint" style="margin-top:-4px">{{ __('8 أحرف فأكثر، فيها حرف كبير وصغير ورقم') }}</p>
        <x-button type="submit" block style="min-height:54px;font-size:17px">{{ __('حفظ والدخول') }}</x-button>
    </form>
</x-layouts.auth>
