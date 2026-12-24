{{-- الهيدر وقائمة الجوال. over: شفاف فوق الهيرو وبيصير صلب عند التمرير --}}
@props(['over' => false])
@php
    // الروابط ونصوص الأزرار من «محتوى الموقع» بلوحة الإدارة (App\Support\SiteContent)
    $content = \App\Support\SiteContent::section('nav');
    $nav = $content['l'];
    $href = fn ($item) => \App\Support\SiteContent::link($item['tag'] ?? '/');
    $isCurrent = fn ($item) => ! str_contains($item['tag'] ?? '', '#') && rtrim($href($item), '/') === rtrim(url()->current(), '/');
    $student = auth('web')->user();
    $trainer = $student ? null : auth('trainer')->user();   // المدرّب الداخل بيشوف زر صفحته بدل الدخول والتسجيل
@endphp
<header @class(['hdr', 'over' => $over])>
    <div class="wrap">
        <x-site.brand />
        <nav class="nav" aria-label="{{ __('القائمة الرئيسية') }}">
            @foreach ($nav as $item)
                <a href="{{ $href($item) }}" @if ($isCurrent($item)) aria-current="page" @endif>{{ $item['t'] }}</a>
            @endforeach
        </nav>
        <div class="acts">
            <x-lang-switch class="hide-m" short />
            @if ($student)
                <x-button :href="route('dashboard')" arrow>{{ __('لوحتي') }}</x-button>
            @elseif ($trainer)
                <x-button :href="route('trainer')" arrow>{{ __('صفحة المدرّب') }}</x-button>
            @else
                <x-button variant="o" class="hide-m" :href="route('login')">{{ $content['f']['login'] ?? __('تسجيل الدخول') }}</x-button>
                <x-button :href="route('register')" arrow>{{ $content['f']['cta'] ?? __('أنشئ حسابك') }}</x-button>
            @endif
            <button class="burger" aria-label="{{ __('فتح القائمة') }}"><x-icon name="menu" /></button>
        </div>
    </div>
</header>

<div class="drawer" role="dialog" aria-label="{{ __('القائمة') }}">
    <div class="scrim"></div>
    <div class="panel">
        <button class="x" aria-label="{{ __('إغلاق القائمة') }}"><x-icon name="x" /></button>
        <x-lang-switch class="in-drawer" />
        @foreach ($nav as $item)
            <a href="{{ $href($item) }}">{{ $item['t'] }}</a>
        @endforeach
        @if ($student)
            <x-button :href="route('dashboard')" style="margin-top:12px">{{ __('لوحتي') }}</x-button>
        @elseif ($trainer)
            <x-button :href="route('trainer')" style="margin-top:12px">{{ __('صفحة المدرّب') }}</x-button>
        @else
            <x-button variant="o" :href="route('login')" style="margin-top:12px">{{ $content['f']['login'] ?? __('تسجيل الدخول') }}</x-button>
            <x-button :href="route('register')">{{ $content['f']['cta'] ?? __('أنشئ حسابك') }}</x-button>
        @endif
    </div>
</div>
