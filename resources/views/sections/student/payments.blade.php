{{-- المدفوعات --}}
@php $P = $d['payments']; $PS = ['paid' => ['ok', 'مدفوعة'], 'due' => ['wr', 'مستحقة'], 'late' => ['bd', 'متأخرة']]; @endphp
<section class="view" id="v-payments">
  <div class="g k">
    @foreach ($P['cards'] as $i => $s)
      <div class="card stat s3" style="--d:{{ $i * 60 }}ms"><div class="top"><span class="ico"><x-icon :name="$s[0]" /></span></div><div class="v">{{ $s[1] }}</div><div class="l">{{ $s[2] }}</div></div>
    @endforeach
  </div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="ch"><h3><x-icon name="pay" />الدفعات والفواتير</h3></div>
    @if ($P['rows'])
      <div class="tw"><table class="stack"><thead><tr><th>البيان</th><th>رقم الفاتورة</th><th>الدورة</th><th>التاريخ</th><th>المبلغ</th><th>الحالة</th></tr></thead><tbody>
        @foreach ($P['rows'] as $p)
          <tr><td><b>{{ $p['label'] }}</b></td><td><span class="en">{{ $p['invoice'] }}</span></td><td>{{ $p['course'] }}</td><td>{{ $p['date'] }}</td><td><b>{{ $p['amount'] }}</b></td><td><span class="pill {{ $PS[$p['status']][0] ?? 'nv' }}">{{ $PS[$p['status']][1] ?? $p['status'] }}</span></td></tr>
        @endforeach
      </tbody></table></div>
      <p class="muted" style="font-size:13px;margin-top:12px">للدفع أو أي استفسار عن الرسوم، تواصل مع إدارة الأكاديمية من <a class="lnk" href="#support">الدعم والتواصل</a>.</p>
    @else
      <p class="empty">ما عليك دفعات حاليًا.</p>
    @endif
  </div>
</section>
