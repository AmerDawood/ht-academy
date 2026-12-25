{{-- القائمة الجانبية للوحة الإدارة (روابط الأقسام بتنبني من resources/js/admin/data.js → VIEWS و GROUPS) --}}
@props(['role' => 'admin'])
@php
    $tr = $role === 'trainer';
    $me = $tr ? auth('trainer')->user() : auth('admin')->user();
    $sub = $tr ? ($me?->title ? \App\Support\Lang::t($me->title) : __('مدرّب')) : $me?->role;
@endphp
<aside class="sb" id="sb" aria-label="{{ __('القائمة الجانبية') }}">
  <button class="x" id="sbx" aria-label="{{ __('إغلاق القائمة') }}"><x-icon name="x" /></button>
  <a class="logo" href="#overview"><img src="{{ asset('assets') }}/img/logo-horizontal-white.png" alt="{{ __('أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي') }}"><span class="role">{{ $tr ? __('لوحة المدرّب') : __('لوحة الإدارة') }}</span></a>
  <div id="navs"></div>
  <div class="help">
    <b>{{ __('الموقع العام') }}</b>
    <p>{{ $tr ? __('شوف دوراتك زي ما بيشوفها الطلاب والزوار.') : __('شوف التغييرات اللي نشرتها كما يراها الزوار.') }}</p>
    <a class="btn b-m b-s" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="globe" />{{ __('فتح الموقع') }}</a>
  </div>
  <div class="me">
    <span class="av">{{ \App\Support\AdminData::initials($me?->name ?? '') }}</span>
    <span><b>{{ $me?->name }}</b><small>{{ $sub }}</small></span>
    <form method="post" action="{{ route($tr ? 'trainer.logout' : 'admin.logout') }}" class="out-f">@csrf<button type="submit" aria-label="{{ __('تسجيل الخروج') }}" title="{{ __('تسجيل الخروج') }}"><x-icon name="logout" /></button></form>
  </div>
</aside>
