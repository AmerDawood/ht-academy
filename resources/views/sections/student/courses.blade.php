{{-- دوراتي --}}
<section class="view" id="v-courses">
  <div class="chips" id="cFilter">
    <button class="chip" aria-pressed="true" data-f="all">الكل</button>
    <button class="chip" aria-pressed="false" data-f="on">قيد الدراسة</button>
    <button class="chip" aria-pressed="false" data-f="done">مكتملة</button>
  </div>
  <div class="cg" id="cGrid">
    @foreach ($d['courses'] as $i => $c)
      @php $complete = $c['status'] === 'graduated' || ($c['total'] && $c['percent'] >= 100); @endphp
      <article class="card cc" data-st="{{ $complete ? 'done' : 'on' }}" data-q="{{ $c['title'] }}" style="--d:{{ $i * 70 }}ms">
        <div class="im"><img src="{{ $c['img'] }}" alt="" loading="lazy"><span class="pill">{{ $c['cat'] }}</span></div>
        <div class="bd">
          <h4>{{ $c['title'] }}</h4>
          <div class="meta">@if ($c['trainer'])<span><x-icon name="user" />{{ $c['trainer'] }}</span>@endif<span><x-icon name="book" /><span class="en">{{ $c['done'] }}</span> من <span class="en">{{ $c['total'] }}</span> خطوة</span></div>
          <div class="pg"><span>{{ $complete ? 'مكتملة' : 'نسبة الإنجاز' }}</span><b>{{ $c['percent'] }}%</b></div>
          <div class="bar"><i data-w="{{ $c['percent'] }}"></i></div>
          <div class="ft">
            <small class="muted">
              @if ($c['status'] === 'suspended') تسجيلك موقوف حاليًا
              @elseif (! $c['total']) المحتوى قيد التجهيز
              @elseif ($complete) {{ $c['status'] === 'graduated' ? 'تخرّجت من الدورة' : 'أنهيت كل الخطوات' }}
              @else الجاي: {{ $c['next'] }}
              @endif
            </small>
            @if ($c['status'] === 'suspended')
              <a class="btn b-o b-s" href="#support"><x-icon name="chat" />تواصل معنا</a>
            @elseif ($complete)
              <a class="btn b-o b-s" href="{{ $c['url'] }}"><x-icon name="eye" />مراجعة</a>
            @else
              <a class="btn b-p b-s" href="{{ $c['url'] }}"><x-icon name="play" />{{ $c['done'] ? 'متابعة' : 'ابدأ' }}</a>
            @endif
          </div>
        </div>
      </article>
    @endforeach
  </div>
  <p class="empty" id="cEmpty" hidden>ما في دورات بهالتصنيف.</p>
</section>
