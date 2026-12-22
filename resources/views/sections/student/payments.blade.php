{{--
    المدفوعات: أول إشي إشعارات الدفع اللي بعتها الطالب مع طلباته (وين وصل كل واحد)،
    وبعدها الدفعات والفواتير اللي بتسجّلها الإدارة لما ينقبل.
--}}
@php
    $P = $d['payments'];
    $PS = ['paid' => ['ok', 'مدفوعة'], 'due' => ['wr', 'مستحقة'], 'late' => ['bd', 'متأخرة']];
    $RS = ['review' => ['wr', 'قيد المراجعة'], 'ok' => ['ok', 'تأكّد الدفع'], 'rejected' => ['bd', 'مرفوض']];
@endphp
<section class="view" id="v-payments">
  @if ($P['rows'])
    <div class="g k">
      @foreach ($P['cards'] as $i => $s)
        <div class="card stat s3" style="--d:{{ $i * 60 }}ms"><div class="top"><span class="ico"><x-icon :name="$s[0]" /></span></div><div class="v">{{ $s[1] }}</div><div class="l">{{ $s[2] }}</div></div>
      @endforeach
    </div>
  @endif

  <div class="card rcp" style="{{ $P['rows'] ? 'margin-top:18px;' : '' }}--d:100ms">
    <div class="ch"><h3><x-icon name="doc" />إشعارات الدفع اللي بعتها</h3>@if ($d['receipts'])<span class="pill nv"><span class="en">{{ count($d['receipts']) }}</span> {{ count($d['receipts']) > 1 ? 'إشعارات' : 'إشعار' }}</span>@endif</div>
    @if ($d['receipts'])
      <div class="lst">
        @foreach ($d['receipts'] as $r)
          <div class="li rq">
            <img src="{{ $r['img'] }}" alt="" loading="lazy">
            <div class="bd">
              <p>{{ $r['title'] }}</p>
              <small>بعتّه {{ $r['sent'] }} · الرسوم <b class="en">{{ $r['amount'] }}</b>@if ($r['invoice']) · فاتورة <span class="en">{{ $r['invoice'] }}</span>@endif</small>
              @if ($r['state'] === 'review')
                <small>الإدارة بتراجع الإشعار وطلبك، وأول ما ينقبل بتفتحلك الدورة.</small>
              @elseif ($r['state'] === 'ok')
                <small>تأكّد الدفع وانقبل طلبك {{ $r['decided'] }}.</small>
              @else
                <small>ما انقبل الطلب {{ $r['decided'] }}. لو عندك سؤال عن الدفع <a class="lnk" href="#support">تواصل معنا</a>.</small>
              @endif
              <ol class="track" aria-label="وين وصل الإشعار">
                <li class="ok">بعتّ الإشعار</li>
                <li class="{{ ['review' => 'on', 'ok' => 'ok', 'rejected' => 'no'][$r['state']] }}">مراجعة الإدارة</li>
                <li class="{{ $r['state'] === 'ok' ? 'ok' : '' }}">{{ $r['state'] === 'rejected' ? 'ما انقبل' : 'ابدأ التعلّم' }}</li>
              </ol>
            </div>
            <div class="rq-a">
              <span class="pill {{ $RS[$r['state']][0] }}">{{ $RS[$r['state']][1] }}</span>
              @if ($r['file'] || $r['state'] === 'review')
                <div class="rq-b">
                  @if ($r['file'])<a class="btn b-o" href="{{ $r['file'] }}" target="_blank" rel="noopener"><x-icon name="eye" />شوف الإشعار</a>@endif
                  @if ($r['state'] === 'review')<button class="btn b-dn" type="button" data-cancel="{{ $r['id'] }}" data-title="{{ $r['title'] }}"><x-icon name="x" />إلغاء الطلب</button>@endif
                </div>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    @else
      <p class="empty">ما بعتّ إشعارات دفع لسا. لما تقدّم على دورة وترفع الإشعار بتلاقيه هون مع حالته.</p>
    @endif
  </div>

  @if ($P['rows'])
    <div class="card" style="margin-top:18px;--d:160ms">
      <div class="ch"><h3><x-icon name="pay" />الدفعات والفواتير</h3></div>
      <div class="tw"><table class="stack"><thead><tr><th>البيان</th><th>رقم الفاتورة</th><th>الدورة</th><th>التاريخ</th><th>المبلغ</th><th>الحالة</th></tr></thead><tbody>
        @foreach ($P['rows'] as $p)
          <tr><td><b>{{ $p['label'] }}</b></td><td><span class="en">{{ $p['invoice'] }}</span></td><td>{{ $p['course'] }}</td><td>{{ $p['date'] }}</td><td><b>{{ $p['amount'] }}</b></td><td><span class="pill {{ $PS[$p['status']][0] ?? 'nv' }}">{{ $PS[$p['status']][1] ?? $p['status'] }}</span></td></tr>
        @endforeach
      </tbody></table></div>
      <p class="muted" style="font-size:13px;margin-top:12px">للدفع أو أي استفسار عن الرسوم، تواصل مع إدارة الأكاديمية من <a class="lnk" href="#support">الدعم والتواصل</a>.</p>
    </div>
  @endif
</section>
