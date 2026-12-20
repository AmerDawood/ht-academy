{{-- الهيدر وقائمة الجوال. over: شفاف فوق الهيرو وبيصير صلب عند التمرير --}}
@props(['over' => false])
@php
    // الروابط ونصوص الأزرار من «محتوى الموقع» بلوحة الإدارة (App\Support\SiteContent)
    $content = \App\Support\SiteContent::section('nav');
    $nav = $content['l'];
    $href = fn ($item) => \App\Support\SiteContent::link($item['tag'] ?? '/');
    $isCurrent = fn ($item) => ! str_contains($item['tag'] ?? '', '#') && rtrim($href($item), '/') === rtrim(url()->current(), '/');
    $student = auth()->user();
@endphp
<header @class(['hdr', 'over' => $over])>
    <div class="wrap">
        <x-site.brand />
        <nav class="nav" aria-label="القائمة الرئيسية">
            @foreach ($nav as $item)
                <a href="{{ $href($item) }}" @if ($isCurrent($item)) aria-current="page" @endif>{{ $item['t'] }}</a>
            @endforeach
        </nav>
        <div class="acts">
            @if ($student)
                <x-button :href="route('dashboard')" arrow>لوحتي</x-button>
            @else
                <x-button variant="o" class="hide-m" :href="route('login')">{{ $content['f']['login'] ?? 'تسجيل الدخول' }}</x-button>
                <x-button :href="route('register')" arrow>{{ $content['f']['cta'] ?? 'أنشئ حسابك' }}</x-button>
            @endif
            <button class="burger" aria-label="فتح القائمة"><x-icon name="menu" /></button>
        </div>
    </div>
</header>

<div class="drawer" role="dialog" aria-label="القائمة">
    <div class="scrim"></div>
    <div class="panel">
        <button class="x" aria-label="إغلاق القائمة"><x-icon name="x" /></button>
        @foreach ($nav as $item)
            <a href="{{ $href($item) }}">{{ $item['t'] }}</a>
        @endforeach
        @if ($student)
            <x-button :href="route('dashboard')" style="margin-top:12px">لوحتي</x-button>
        @else
            <x-button variant="o" :href="route('login')" style="margin-top:12px">{{ $content['f']['login'] ?? 'تسجيل الدخول' }}</x-button>
            <x-button :href="route('register')">{{ $content['f']['cta'] ?? 'أنشئ حسابك' }}</x-button>
        @endif
    </div>
</div>
