{{-- دوراتي --}}
<section class="view" id="v-courses">
  <div class="chips" id="cFilter">
    <button class="chip" aria-pressed="true" data-f="all">{{ __('الكل') }}</button>
    <button class="chip" aria-pressed="false" data-f="on">{{ __('قيد الدراسة') }}</button>
    <button class="chip" aria-pressed="false" data-f="done">{{ __('مكتملة') }}</button>
  </div>
  <div class="cg" id="cGrid">
    @foreach ($d['courses'] as $i => $c)
      @php $complete = $c['status'] === 'graduated' || ($c['total'] && $c['percent'] >= 100); @endphp
      <article class="card cc" data-st="{{ $complete ? 'done' : 'on' }}" data-q="{{ $c['title'] }}" style="--d:{{ $i * 70 }}ms">
        <div class="im"><img src="{{ $c['img'] }}" alt="" loading="lazy"><span class="pill">{{ $c['cat'] }}</span></div>
        <div class="bd">
          <h4>{{ $c['title'] }}</h4>
          <div class="meta">@if ($c['trainer'])<span><x-icon name="user" />{{ $c['trainer'] }}</span>@endif<span><x-icon name="book" /><span class="en">{{ $c['done'] }}</span> {{ __('من') }} <span class="en">{{ $c['total'] }}</span> {{ __('خطوة') }}</span></div>
          <div class="pg"><span>{{ $complete ? __('مكتملة') : __('نسبة الإنجاز') }}</span><b>{{ $c['percent'] }}%</b></div>
          <div class="bar"><i data-w="{{ $c['percent'] }}"></i></div>
          <div class="ft">
            <small class="muted">
              @if ($c['status'] === 'suspended') {{ __('تسجيلك موقوف حاليًا') }}
              @elseif (! $c['total']) {{ __('المحتوى قيد التجهيز') }}
              @elseif ($complete) {{ $c['status'] === 'graduated' ? __('تخرّجت من الدورة') : __('أنهيت كل الخطوات') }}
              @else {{ __('الجاي:') }} {{ $c['next'] }}
              @endif
            </small>
            @if ($c['status'] === 'suspended')
              <a class="btn b-o b-s" href="#support"><x-icon name="chat" />{{ __('تواصل معنا') }}</a>
            @elseif ($complete)
              <a class="btn b-o b-s" href="{{ $c['url'] }}"><x-icon name="eye" />{{ __('مراجعة') }}</a>
            @else
              <a class="btn b-p b-s" href="{{ $c['url'] }}"><x-icon name="play" />{{ $c['done'] ? __('متابعة') : __('ابدأ') }}</a>
            @endif
          </div>
        </div>
      </article>
    @endforeach
  </div>
  <p class="empty" id="cEmpty" hidden>{{ __('ما في دورات بهالتصنيف.') }}</p>
</section>
