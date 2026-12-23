{{-- الشريط العلوي: العنوان، البحث، الإشعارات، الحساب --}}
@props(['notes' => [], 'unread' => false])
<header class="tb" id="tb">
  <button class="ibtn burger" id="burger" aria-label="{{ __('فتح القائمة') }}"><x-icon name="menu" /></button>
  <div class="ttl"><small id="greet" data-name="{{ explode(' ', trim(auth()->user()?->name ?? ''))[0] }}">{{ __('أهلاً') }}</small><h1 id="vtitle">{{ __('نظرة عامة') }}</h1></div>
  <label class="srch" for="q"><x-icon name="search" /><input id="q" type="search" placeholder="{{ __('ابحث في دوراتك وموادك') }}" autocomplete="off"></label>
  <div class="acts" style="display:flex;gap:10px;align-items:center">
    <x-lang-switch class="ibtn" />
    <button class="ibtn" id="bell" aria-label="{{ __('الإشعارات') }}" aria-expanded="false"><x-icon name="bell" />@if ($unread)<span class="dt"></span>@endif</button>
    <a class="who" href="{{ route('dashboard') }}#settings"><span class="av">{{ \App\Support\AdminData::initials(auth()->user()?->name ?? '') }}</span><div><b>{{ auth()->user()?->name }}</b><small>{{ __('طالب') }}</small></div></a>
  </div>
  <div class="pop" id="pop" role="dialog" aria-label="{{ __('الإشعارات') }}">
    <h4>{{ __('الإشعارات') }} @if ($notes)<button class="lnk" id="readall">{{ __('تعليم الكل كمقروء') }}</button>@endif</h4>
    <div id="notes">
      @forelse ($notes as $n)
        <a href="{{ $n['href'] }}"><span class="ico nic"><x-icon :name="$n['icon']" /></span><span><p>{{ $n['text'] }}</p><small>{{ $n['ago'] }}</small></span></a>
      @empty
        <p class="empty" style="padding:18px 10px">{{ __('ما في إشعارات لسا. أول ما يصير شي على حسابك بيظهر هون.') }}</p>
      @endforelse
    </div>
  </div>
</header>
