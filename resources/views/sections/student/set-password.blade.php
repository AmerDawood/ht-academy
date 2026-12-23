{{-- حساب انعمل تلقائيًا من طلب تسجيل بالموقع: لازم يعمل كلمة سر قبل ما يكمل (ما في زر إغلاق) --}}
@php $me = auth()->user(); @endphp
<div class="mdl pw-mdl" id="pwSet" role="dialog" aria-modal="true" aria-labelledby="pwT">
  <div class="mdl-bx">
    <div class="mdl-bd">
      <span class="pw-ico"><x-icon name="lock" /></span>
      <h3 id="pwT">{{ __('أهلاً') }} {{ explode(' ', trim($me->name))[0] }}{{ __('، اعمل كلمة سر لحسابك') }}</h3>
      <p class="muted">{{ __('عملنا لك حساب من بيانات طلب التسجيل. بتدخل فيه بعدين ببريدك') }} <b class="en" style="color:var(--head)">{{ $me->email }}</b> {{ __('وكلمة السر اللي بتختارها هلأ.') }}</p>
      <form id="pwSetForm" class="fm one" novalidate>
        <label class="f">{{ __('كلمة السر') }}<input name="password" type="password" autocomplete="new-password"><span class="er" data-e="password"></span></label>
        <label class="f">{{ __('تأكيد كلمة السر') }}<input name="password_confirmation" type="password" autocomplete="new-password"></label>
        <p class="muted" style="font-size:12.5px">{{ __('8 أحرف فأكثر، فيها حرف كبير وصغير ورقم.') }}</p>
        <button class="btn b-p" type="submit"><x-icon name="check" />{{ __('حفظ ومتابعة') }}</button>
      </form>
    </div>
  </div>
</div>
