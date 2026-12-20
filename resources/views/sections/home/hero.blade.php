{{-- الهيرو: أعمدة صور متحركة بالخلفية + العنوان + زرين + البحث، وآخره موجة --}}
@php
    // النصوص والصور من «محتوى الموقع». 7 أعمدة بخمس صور، كل عمود بيبدأ من مكان مختلف بالقائمة،
    // وكل عمود بيتكرر مرتين عشان الحركة تكون متصلة
    $f = $c['f'];
    $photos = array_column($c['l'], 'img') ?: ['03', '07', '01', '09', '05'];
    $n = count($photos);
    $columns = array_map(fn ($i) => array_map(fn ($k) => $photos[($i * 3 + $k) % $n], range(0, 4)), range(0, 6));
@endphp
<section class="hero hero3">
    <div class="ov"></div>
    <div class="mosaic" aria-hidden="true">
        @foreach ($columns as $column)
            <div class="col">
                @foreach ([...$column, ...$column] as $photo)
                    <img src="{{ \App\Support\SiteContent::image($photo) }}" alt="">
                @endforeach
            </div>
        @endforeach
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
            <button class="hs-go" type="submit">ابحث</button>
        </form>
    </div>

    {{-- نهاية القسم: موجة بلون خلفية الصفحة --}}
    <x-wave class="hero-wave" />
</section>
