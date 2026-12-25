{{-- الشريط العلوي: العنوان، البحث، الوضع الليلي، الإشعارات، الحساب (للإدارة وللمدرّب) --}}
@props(['role' => 'admin'])
@php
    $tr = $role === 'trainer';
    $me = $tr ? auth('trainer')->user() : auth('admin')->user();
    $sub = $tr ? ($me?->title ? \App\Support\Lang::t($me->title) : __('مدرّب')) : $me?->role;
@endphp
<header class="tb" id="tb">
    <button class="ibtn burger" id="burger" aria-label="{{ __('فتح القائمة') }}"><x-icon name="menu" /></button>
    <div class="ttl"><small id="greet">{{ __('مساء الخير، حسن') }}</small><h1 id="vtitle">{{ __('نظرة عامة') }}</h1></div>
    <label class="srch" for="q"><x-icon name="search" /><input id="q" type="search" placeholder="{{ $tr ? __('ابحث عن طالب أو دورة') : __('ابحث عن طالب أو دورة أو فاتورة') }}" autocomplete="off"></label>
    <div class="acts" style="display:flex;gap:10px;align-items:center">
      <x-lang-switch class="ibtn" />
      <button class="ibtn" id="theme" aria-label="{{ __('الوضع الليلي') }}"><x-icon name="moon" /></button>
      <button class="ibtn" id="bell" aria-label="{{ __('الإشعارات') }}" aria-expanded="false"><x-icon name="bell" /><span class="dt"></span></button>
      <a class="who" href="{{ $tr ? '#overview' : '#settings' }}"><span class="av">{{ \App\Support\AdminData::initials($me?->name ?? '') }}</span><div><b>{{ $me?->name }}</b><small>{{ $sub }}</small></div></a>
    </div>
    <div class="pop" id="pop" role="dialog" aria-label="{{ __('الإشعارات') }}">
      <h4>{{ __('الإشعارات') }} <button class="lnk" id="readall">{{ __('تعليم الكل كمقروء') }}</button></h4>
      <div id="notes"></div>
    </div>
  </header>
