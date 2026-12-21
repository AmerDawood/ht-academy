{{-- الشهادات --}}
<section class="view" id="v-certificates">
  <div class="cg cg3">
    @foreach ($d['certificates'] as $i => $c)
      <article class="card cert {{ $c['state'] === 'issued' ? '' : 'lock' }}" style="--d:{{ $i * 80 }}ms">
        <div class="pv"><img src="{{ asset('assets/img/mark-color.png') }}" alt=""><small>شهادة إتمام دورة</small><h5>{{ $c['title'] }}</h5><small>تشهد الأكاديمية بأن {{ $c['name'] }} أتمّ الدورة بنجاح</small><span class="sg">توقيع المدير</span><span class="q"></span></div>
        <div class="bd">
          <div style="display:flex;justify-content:space-between;gap:8px;align-items:center"><b style="color:var(--head)">{{ $c['title'] }}</b>
            @if ($c['state'] === 'issued')<span class="pill ok">موثّقة</span>@elseif ($c['state'] === 'ready')<span class="pill wr">قيد الإصدار</span>@else<span class="pill nv">قيد الإنجاز</span>@endif
          </div>
          @if ($c['state'] === 'issued')
            <small class="muted">صدرت {{ $c['date'] }} · رقم الشهادة <span class="en" style="white-space:nowrap">{{ $c['number'] }}</span></small>
            <div class="ft"><a class="btn b-p b-s" href="{{ route('dashboard.certificate', $c['id']) }}" target="_blank"><x-icon name="eye" />عرض وطباعة</a><button class="btn b-o b-s" type="button" data-copy="{{ $c['number'] }}"><x-icon name="copy" />نسخ الرقم</button></div>
          @elseif ($c['state'] === 'ready')
            <small class="muted">أنهيت الدورة، والإدارة بتجهّز شهادتك.</small>
          @else
            <small class="muted">{{ $c['percent'] >= 100 ? 'أنهيت كل الخطوات، بانتظار اعتماد الإدارة' : 'باقي '.(100 - $c['percent']).'% لتحصل عليها' }}</small>
            <div class="bar"><i data-w="{{ $c['percent'] }}"></i></div>
          @endif
        </div>
      </article>
    @endforeach
  </div>
</section>
