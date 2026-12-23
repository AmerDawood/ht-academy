{{-- نظرة عامة (طالب عنده دورة مقبولة) --}}
@php
    $c = $d['continue'];
    $avg = $d['stats']['avg'];
    $act = $d['activity'];
    $mx = max(1, max(array_column($act['days'], 1)));
@endphp
<section class="view" id="v-overview">
  <div class="g">
    <div class="card wel s12">
      <div class="tx">
        <span class="tag">{{ count($d['courses']) > 1 ? count($d['courses']).' '.__('دورات بحسابك') : $c['title'] }}</span>
        <h2>{{ __('أهلاً بعودتك يا') }} {{ $d['first'] }}</h2>
        <p>
          @if ($c && $c['total'] === 0) {{ __('الإدارة لسا بتجهّز محتوى الدورة، وأول ما تنزل الدروس بتلاقيها هون.') }}
          @elseif ($c && $c['percent'] >= 100) {{ __('أنهيت كل الخطوات، والإدارة بتراجع وبتصدر شهادتك.') }}
          @elseif ($c && ! $c['done']) {{ __('دورتك جاهزة. أول خطوة: «') }}{{ $c['next'] }}»
          @elseif ($c) {{ __('الخطوة الجاية: «') }}{{ $c['next'] }}»
          @endif
        </p>
        <div class="acts">
          @if ($c && $c['total'])<a class="btn b-p" href="{{ $c['url'] }}"><x-icon name="play" />{{ $c['done'] ? __('تابع التعلّم') : __('ابدأ أول خطوة') }}</a>@endif
          <a class="lnk" href="#tasks">{{ __('مهامي') }}<x-icon name="arrow-l" style="width:16px" /></a>
        </div>
      </div>
      <div class="ring" data-p="{{ $avg }}"><svg viewBox="0 0 140 140"><circle class="tr" cx="70" cy="70" r="60"/><circle class="vl" cx="70" cy="70" r="60"/></svg><div><b class="en">{{ $avg }}%</b><small>{{ __('إنجازك') }}</small></div></div>
    </div>
  </div>

  <div class="g k" style="margin-top:18px">
    @foreach ($d['stats']['cards'] as $i => $s)
      <div class="card stat s3" style="--d:{{ 60 + $i * 60 }}ms"><div class="top"><span class="ico"><x-icon :name="$s[0]" /></span>@if ($s[3])<span class="tr">{!! preg_replace('/^([+-]?\d+%?)/u', '<span class="en">$1</span>', e($s[3])) !!}</span>@endif</div><div class="v">{{ $s[1] }}</div><div class="l">{{ $s[2] }}</div></div>
    @endforeach
  </div>

  <div class="g" style="margin-top:18px">
    <div class="card s8" style="--d:120ms">
      <div class="ch"><h3><x-icon name="layers" />{{ __('دوراتي الحالية') }}</h3><a class="lnk" href="#courses">{{ __('كل الدورات') }}<x-icon name="arrow-l" style="width:16px" /></a></div>
      <div class="crs">
        @foreach (collect($d['courses'])->where('status', 'active')->take(4) as $cc)
          <div class="cr"><img src="{{ $cc['img'] }}" alt=""><div><h4>{{ $cc['title'] }}</h4><small>{{ $cc['total'] ? ($cc['percent'] >= 100 ? __('أنهيت كل الخطوات') : __('الجاي:').' '.$cc['next']) : __('المحتوى قيد التجهيز') }}</small><div class="pg"><div class="bar"><i data-w="{{ $cc['percent'] }}"></i></div><b class="en">{{ $cc['percent'] }}%</b></div></div><a class="btn b-p b-s" href="{{ $cc['url'] }}"><x-icon name="play" />{{ __('متابعة') }}</a></div>
        @endforeach
        @if (collect($d['courses'])->where('status', 'active')->isEmpty())
          <p class="empty">{{ __('ما عندك دورة قيد الدراسة حاليًا.') }} <a class="lnk" href="#explore">{{ __('تصفّح الدورات') }}</a></p>
        @endif
      </div>
    </div>
    <div class="card s4" style="--d:180ms">
      <div class="ch"><h3><x-icon name="chart" />{{ __('نشاطك هالأسبوع') }}</h3><span class="pill">{{ __('خطوات') }}</span></div>
      <div class="act">
        @foreach ($act['days'] as [$day, $n])
          <div class="{{ $n === $mx && $n > 0 ? 'hi' : '' }}"><em class="en">{{ $n ?: '' }}</em><i data-h="{{ $n / $mx * 100 }}"></i><small>{{ $day }}</small></div>
        @endforeach
      </div>
      <div class="sum"><div><b class="en">{{ $act['total'] }}</b><small>{{ __('خطوة خلّصتها') }}</small></div><div><b class="en">{{ $act['change'] === null ? '—' : ($act['change'] >= 0 ? '+' : '').$act['change'].'%' }}</b><small>{{ __('عن الأسبوع الماضي') }}</small></div></div>
    </div>
  </div>

  @if ($d['tasks']['upcoming'])
    <div class="card" style="margin-top:18px;--d:220ms">
      <div class="ch"><h3><x-icon name="edit" />{{ __('مهام بانتظارك') }}</h3><a class="lnk" href="#tasks">{{ __('كل المهام') }}<x-icon name="arrow-l" style="width:16px" /></a></div>
      <div class="lst">
        @foreach (array_slice($d['tasks']['upcoming'], 0, 3) as $t)
          <a class="li" href="{{ $t['url'] }}"><span class="ico"><x-icon name="edit" /></span><div class="bd"><p>{{ $t['title'] }}</p><small>{{ $t['course'] }} {{ __('· التسليم:') }} {{ $t['due'] }}</small></div>@if ($t['late'])<span class="pill bd">{{ __('فات الموعد') }}</span>@else<span class="pill wr">{{ __('بانتظارك') }}</span>@endif</a>
        @endforeach
      </div>
    </div>
  @endif
</section>
