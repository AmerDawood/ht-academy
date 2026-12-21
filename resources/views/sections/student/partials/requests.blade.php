{{-- طلبات التسجيل: قيد المراجعة أو مرفوضة --}}
@if ($d['requests'])
  <div class="card reqs" style="margin-top:18px;--d:60ms">
    <div class="ch"><h3><x-icon name="clock" />طلبات التسجيل</h3><span class="pill nv"><span class="en">{{ count($d['requests']) }}</span> {{ count($d['requests']) > 1 ? 'طلبات' : 'طلب' }}</span></div>
    <div class="lst">
      @foreach ($d['requests'] as $r)
        <div class="li rq">
          <img src="{{ $r['img'] }}" alt="" loading="lazy">
          <div class="bd">
            <p>{{ $r['title'] }}</p>
            @if ($r['status'] === 'pending')
              <small>قدّمت {{ $r['when'] }}{{ $r['receipt'] ? ' مع إشعار الدفع' : '' }}. الإدارة بتراجع طلبك، وأول ما ينقبل بتفتحلك الدورة هون.</small>
              <ol class="track" aria-label="مراحل الطلب"><li class="ok">قدّمت الطلب</li><li class="on">مراجعة الإدارة</li><li>ابدأ التعلّم</li></ol>
            @else
              <small>ما انقبل الطلب. لو عندك سؤال تواصل معنا، أو قدّم على دورة ثانية.</small>
            @endif
          </div>
          @if ($r['status'] === 'pending')
            <span class="pill wr">قيد المراجعة</span>
            <button class="lnk" type="button" data-cancel="{{ $r['id'] }}" data-title="{{ $r['title'] }}">إلغاء الطلب</button>
          @else
            <span class="pill bd">مرفوض</span>
          @endif
        </div>
      @endforeach
    </div>
  </div>
@endif
