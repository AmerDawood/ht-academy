{{-- نظرة عامة (طالب عنده دورة مقبولة) --}}
@php
    $c = $d['continue'];
    $avg = $d['stats']['avg'];
    $act = $d['activity'];
    $mx = max(1, max(array_column($act['days'], 1)));
    $mark = $avg >= 100 ? 'خلّصت كل الخطوات' : ($avg >= 50 ? 'تقدّمك ممتاز' : ($avg > 0 ? 'كمّل، أنت ماشي صح' : 'يلا نبدأ'));
@endphp
<section class="view" id="v-overview">
  <div class="g">
    <div class="card wel s12">
      <svg class="ecg" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 70 H380 l18 -26 16 52 22 -92 20 116 16 -50 H700 l14 -18 14 30 14 -12 H1200"/></svg>
      <div class="tx">
        <span class="tag">{{ count($d['courses']) > 1 ? count($d['courses']).' دورات بحسابك' : 'دورة '.$c['title'] }}</span>
        <h2>أهلاً بعودتك يا {{ $d['first'] }}،<br><mark>{{ $mark }}</mark></h2>
        <p>
          @if ($c && $c['total'] === 0)
            الإدارة لسا بتجهّز محتوى «{{ $c['title'] }}»، وأول ما تنزل الدروس بتلاقيها هون.
          @elseif ($c && $c['percent'] >= 100)
            أنهيت كل خطوات «{{ $c['title'] }}». الإدارة بتراجع وبتصدر شهادتك.
          @elseif ($c)
            أنهيت {{ $avg }}% من خطتك. الخطوة الجاية: «{{ $c['next'] }}» بدورة {{ $c['title'] }}.
          @endif
        </p>
        <div class="acts">
          @if ($c)<a class="btn b-m" href="{{ $c['url'] }}"><x-icon name="play" />{{ $c['done'] ? 'تابع التعلّم' : 'ابدأ أول خطوة' }}</a>@endif
          <a class="btn b-g" href="#tasks"><x-icon name="quiz" />مهامي</a>
        </div>
      </div>
      <div class="ring" data-p="{{ $avg }}"><svg viewBox="0 0 140 140"><circle class="tr" cx="70" cy="70" r="60"/><circle class="vl" cx="70" cy="70" r="60"/></svg><div><b class="en">{{ $avg }}%</b><small>إنجازك</small></div></div>
    </div>
  </div>

  @include('sections.student.partials.requests')

  <div class="g k" style="margin-top:18px">
    @foreach ($d['stats']['cards'] as $i => $s)
      <div class="card stat s3" style="--d:{{ 60 + $i * 60 }}ms"><div class="top"><span class="ico"><x-icon :name="$s[0]" /></span>@if ($s[3])<span class="tr">{!! preg_replace('/^([+-]?\d+%?)/u', '<span class="en">$1</span>', e($s[3])) !!}</span>@endif</div><div class="v">{{ $s[1] }}</div><div class="l">{{ $s[2] }}</div></div>
    @endforeach
  </div>

  <div class="g" style="margin-top:18px">
    <div class="card s8" style="--d:120ms">
      <div class="ch"><h3><x-icon name="layers" />دوراتي الحالية</h3><a class="lnk" href="#courses">كل الدورات<x-icon name="arrow-l" style="width:16px" /></a></div>
      <div class="crs">
        @foreach (collect($d['courses'])->where('status', 'active')->take(4) as $cc)
          <div class="cr"><img src="{{ $cc['img'] }}" alt=""><div><h4>{{ $cc['title'] }}</h4><small>{{ $cc['total'] ? ($cc['percent'] >= 100 ? 'أنهيت كل الخطوات' : 'الجاي: '.$cc['next']) : 'المحتوى قيد التجهيز' }}</small><div class="pg"><div class="bar"><i data-w="{{ $cc['percent'] }}"></i></div><b class="en">{{ $cc['percent'] }}%</b></div></div><a class="btn b-p b-s" href="{{ $cc['url'] }}"><x-icon name="play" />متابعة</a></div>
        @endforeach
        @if (collect($d['courses'])->where('status', 'active')->isEmpty())
          <p class="empty">ما عندك دورة قيد الدراسة حاليًا. <a class="lnk" href="#explore">تصفّح الدورات</a></p>
        @endif
      </div>
    </div>
    <div class="card s4" style="--d:180ms">
      <div class="ch"><h3><x-icon name="chart" />نشاطك هالأسبوع</h3><span class="pill">خطوات</span></div>
      <div class="act">
        @foreach ($act['days'] as [$day, $n])
          <div class="{{ $n === $mx && $n > 0 ? 'hi' : '' }}"><em class="en">{{ $n ?: '' }}</em><i data-h="{{ $n / $mx * 100 }}"></i><small>{{ $day }}</small></div>
        @endforeach
      </div>
      <div class="sum"><div><b class="en">{{ $act['total'] }}</b><small>خطوة خلّصتها</small></div><div><b class="en">{{ $act['change'] === null ? '—' : ($act['change'] >= 0 ? '+' : '').$act['change'].'%' }}</b><small>عن الأسبوع الماضي</small></div></div>
    </div>
  </div>

  @if ($d['tasks']['upcoming'])
    <div class="card" style="margin-top:18px;--d:220ms">
      <div class="ch"><h3><x-icon name="edit" />مهام بانتظارك</h3><a class="lnk" href="#tasks">كل المهام<x-icon name="arrow-l" style="width:16px" /></a></div>
      <div class="lst">
        @foreach (array_slice($d['tasks']['upcoming'], 0, 3) as $t)
          <a class="li" href="{{ $t['url'] }}"><span class="ico"><x-icon name="edit" /></span><div class="bd"><p>{{ $t['title'] }}</p><small>{{ $t['course'] }} · التسليم: {{ $t['due'] }}</small></div>@if ($t['late'])<span class="pill bd">فات الموعد</span>@else<span class="pill wr">بانتظارك</span>@endif</a>
        @endforeach
      </div>
    </div>
  @endif
</section>
