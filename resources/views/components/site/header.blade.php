{{-- الهيدر وقائمة الجوال. over: شفاف فوق الهيرو وبيصير صلب عند التمرير --}}
@props(['over' => false])
@php
    $nav = config('academy.nav');
    $isCurrent = fn ($item) => empty($item['hash']) && request()->routeIs($item['route']);
    $href = fn ($item) => route($item['route']).(isset($item['hash']) ? '#'.$item['hash'] : '');
@endphp
<header @class(['hdr', 'over' => $over])>
    <div class="wrap">
        <x-site.brand />
        <nav class="nav" aria-label="القائمة الرئيسية">
            @foreach ($nav as $item)
                <a href="{{ $href($item) }}" @if ($isCurrent($item)) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="acts">
            <x-button variant="o" class="hide-m" :href="route('login')">تسجيل الدخول</x-button>
            <x-button :href="route('register')" arrow>أنشئ حسابك</x-button>
            <button class="burger" aria-label="فتح القائمة"><x-icon name="menu" /></button>
        </div>
    </div>
</header>

<div class="drawer" role="dialog" aria-label="القائمة">
    <div class="scrim"></div>
    <div class="panel">
        <button class="x" aria-label="إغلاق القائمة"><x-icon name="x" /></button>
        @foreach ($nav as $item)
            <a href="{{ $href($item) }}">{{ $item['label'] }}</a>
        @endforeach
        <x-button variant="o" :href="route('login')" style="margin-top:12px">تسجيل الدخول</x-button>
        <x-button :href="route('register')">أنشئ حسابك</x-button>
    </div>
</div>
