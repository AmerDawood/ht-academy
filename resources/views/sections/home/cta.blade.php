{{-- دعوة للتسجيل آخر الصفحة --}}
<section class="sec" style="padding-top:0">
    <div class="wrap">
        <div class="cta rv">
            <img class="wm" src="{{ asset('assets/img/mark-white.png') }}" alt="">
            <div style="position:relative"><h2>{{ $c['f']['title'] }}</h2>@if ($c['f']['sub'])<p>{{ $c['f']['sub'] }}</p>@endif</div>
            <div class="b">
                @if ($c['f']['b1'])<x-button variant="w" :href="\App\Support\SiteContent::link($c['f']['b1l'])" arrow>{{ $c['f']['b1'] }}</x-button>@endif
                @if ($c['f']['b2'])<x-button variant="g" :href="\App\Support\SiteContent::link($c['f']['b2l'])">{{ $c['f']['b2'] }}</x-button>@endif
            </div>
        </div>
    </div>
</section>
