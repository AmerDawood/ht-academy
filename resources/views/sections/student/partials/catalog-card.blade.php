{{-- بطاقة دورة متاحة للتقديم. $c من StudentData::catalog --}}
<article class="card cc xc" data-cat="{{ $c['catSlug'] }}" data-q="{{ $c['title'] }}" style="--d:{{ ($i ?? 0) * 60 }}ms">
  <div class="im"><img src="{{ $c['img'] }}" alt="" loading="lazy"><span class="pill">{{ $c['cat'] }}</span></div>
  <div class="bd">
    <h4>{{ $c['title'] }}</h4>
    <div class="meta">
      @if ($c['hours'])<span><x-icon name="clock" /><span class="en">{{ $c['hours'] }}</span> {{ __('ساعة') }}</span>@endif
      <span><x-icon name="calendar" /><span class="en">{{ $c['weeks'] }}</span> {{ $c['weeks'] > 2 && $c['weeks'] < 11 ? __('أسابيع') : __('أسبوع') }}</span>
      <span><x-icon name="map-pin" />{{ $c['mode'] }}</span>
    </div>
    @if ($c['desc'])<p class="muted ds">{{ \Illuminate\Support\Str::limit($c['desc'], 120) }}</p>@endif
    <div class="ft">
      <b class="price">{{ $c['price'] ? number_format($c['price']).' ₪' : __('مجانية') }}</b>
      @switch($c['mine'])
        @case('pending')<span class="pill wr"><x-icon name="clock" />{{ __('تم التقديم · بانتظار الموافقة') }}</span>@break
        @case('active')
        @case('graduated')<a class="btn b-o b-s" href="{{ route('learn', $c['slug']) }}"><x-icon name="play" />{{ __('ادخل الدورة') }}</a>@break
        @case('suspended')<span class="pill nv">{{ __('تسجيلك موقوف') }}</span>@break
        @default
          @if ($c['closed'])<span class="pill nv">{{ __('التسجيل مغلق') }}</span>
          @else<button class="btn b-p b-s" type="button" data-apply="{{ $c['slug'] }}" data-title="{{ $c['title'] }}" data-img="{{ $c['img'] }}" data-price="{{ $c['price'] ? number_format($c['price']).' ₪' : __('مجانية') }}" data-meta="{{ trim(($c['hours'] ? $c['hours'].' '.__('ساعة ·').' ' : '').$c['weeks'].' '.__('أسبوع ·').' '.$c['mode'].($c['trainer'] ? ' · '.$c['trainer'] : '')) }}" data-url="{{ route('courses.show', $c['slug']) }}"><x-icon name="send" />{{ __('قدّم الآن') }}</button>@endif
      @endswitch
    </div>
  </div>
</article>
