{{-- الإعدادات: بيانات الطالب وكلمة السر --}}
@php $me = auth()->user(); @endphp
<section class="view" id="v-settings">
  <div class="g">
    <div class="card s7">
      <div class="ch"><h3><x-icon name="user" />{{ __('بياناتي') }}</h3></div>
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px"><span class="av" style="width:64px;height:64px;font-size:20px">{{ \App\Support\AdminData::initials($me->name) }}</span><div><b style="color:var(--head)">{{ $me->name }}</b><p class="muted" style="font-size:13px">{{ __('طالب منذ') }} {{ \App\Support\AdminData::date($me->created_at) }}</p></div></div>
      <form class="fm" id="setForm" novalidate>
        <label class="f">{{ __('الاسم الكامل') }}<input name="name" value="{{ $me->name }}" autocomplete="name"><span class="er" data-e="name"></span></label>
        <label class="f">{{ __('رقم الهاتف') }}<input name="phone" class="en" type="tel" dir="ltr" value="{{ $me->phone }}" inputmode="tel" autocomplete="tel" data-intl><span class="er" data-e="phone"></span></label>
        <label class="f">{{ __('البريد الإلكتروني') }}<input name="email" class="en" style="text-align:{{ \App\Support\Lang::isEn() ? 'left' : 'right' }}" value="{{ $me->email }}" type="email" autocomplete="email"><span class="er" data-e="email"></span></label>
        <label class="f">{{ __('الدولة') }}<select name="country">@foreach (config('academy.countries') as $country)<option value="{{ $country }}" @selected($country === $me->country)>{{ \App\Support\Lang::t($country) }}</option>@endforeach @if ($me->country && ! in_array($me->country, config('academy.countries')))<option selected>{{ $me->country }}</option>@endif</select></label>
        <div class="full"><button class="btn b-p" type="submit">{{ __('حفظ التغييرات') }}</button></div>
      </form>
    </div>
    <div class="card s5" style="--d:80ms">
      <div class="ch"><h3><x-icon name="lock" />{{ __('تغيير كلمة السر') }}</h3></div>
      <form class="fm one" id="pwForm" novalidate>
        <label class="f">{{ __('كلمة السر الحالية') }}<input name="current" type="password" autocomplete="current-password"><span class="er" data-e="current"></span></label>
        <label class="f">{{ __('كلمة السر الجديدة') }}<input name="password" type="password" autocomplete="new-password"><span class="er" data-e="password"></span></label>
        <label class="f">{{ __('تأكيد كلمة السر الجديدة') }}<input name="password_confirmation" type="password" autocomplete="new-password"></label>
        <p class="muted" style="font-size:12.5px">{{ __('8 أحرف فأكثر، فيها حرف كبير وصغير ورقم.') }}</p>
        <div><button class="btn b-o" type="submit"><x-icon name="lock" />{{ __('تغيير كلمة السر') }}</button></div>
      </form>
    </div>
  </div>
</section>
