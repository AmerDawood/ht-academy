{{-- الهيرو: صورة وحدة بالخلفية تحت طبقة كحلي + العنوان + زرين + البحث، وآخره موجة --}}
@php
    // النصوص من «محتوى الموقع». الخلفية صورة الطبيب والمتدرّبين (23 ديسمبر) تحت طبقة كحلي غامقة
    $f = $c['f'];
@endphp
<section class="hero hero3">
    <div class="ov"></div>
    <div class="hero-photo" aria-hidden="true">
        <picture>
            <source media="(max-width:700px)" srcset="{{ asset('assets/img/hero-doctor-m.webp') }}">
            <img src="{{ asset('assets/img/hero-doctor.webp') }}" alt="" width="1755" height="896" fetchpriority="high">
        </picture>
    </div>

    <div class="wrap hero-in">
        @if ($f['badge'])<span class="pill hp"><x-icon name="heart" /> {{ $f['badge'] }}</span>@endif
        <h1>{{ $f['h1'] }}@if ($f['hl'])<br><span class="hl">{{ $f['hl'] }}</span>@endif</h1>
        @if ($f['sub'])<p class="sub">{{ $f['sub'] }}</p>@endif

        <div class="hero-cta">
            @if ($f['b1'])<a class="hbtn hbtn-p" href="{{ \App\Support\SiteContent::link($f['b1l']) }}">{{ $f['b1'] }} <x-icon name="arrow-l" /></a>@endif
            @if ($f['b2'])<a class="hbtn hbtn-o" href="{{ str_starts_with($f['b2l'], '#') ? $f['b2l'] : \App\Support\SiteContent::link($f['b2l']) }}">{{ $f['b2'] }}</a>@endif
        </div>

        <form class="hsearch" id="hsearch" role="search">
            <label for="hq"><x-icon name="search" /><input id="hq" type="search" placeholder="{{ $f['ph'] }}" autocomplete="off"></label>
            <button class="hs-go" type="submit">{{ __('ابحث') }}</button>
        </form>
    </div>

    {{-- نهاية القسم: موجة بلون خلفية الصفحة --}}
    <x-wave class="hero-wave" />
</section>
