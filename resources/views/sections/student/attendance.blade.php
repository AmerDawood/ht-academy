{{-- الحضور --}}
<section class="view" id="v-attendance">
  <div class="g">
    <div class="card s4">
      <div class="ch"><h3><x-icon name="check-c" />نسبة حضورك</h3></div>
      <div class="big"><div class="ring" data-p="94"><svg viewBox="0 0 140 140"><circle class="tr" cx="70" cy="70" r="60"/><circle class="vl" cx="70" cy="70" r="60"/></svg><div><b class="en">94%</b><small>حضور</small></div></div>
        <div class="lst" style="flex:1"><div class="li"><div class="bd"><p class="en" style="text-align:start">32</p><small>جلسة حضرتها</small></div></div><div class="li"><div class="bd"><p class="en" style="text-align:start">2</p><small>غياب بعذر</small></div></div></div></div>
      <p class="muted" style="font-size:13px;margin-top:12px">الحد الأدنى للحصول على الشهادة 85% حضور.</p>
    </div>
    <div class="card s8" style="--d:80ms">
      <div class="ch"><h3><x-icon name="chart" />الحضور حسب الدورة</h3></div>
      <div class="lst" id="attC"></div>
    </div>
  </div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="ch"><h3><x-icon name="calendar" />آخر الجلسات</h3></div>
    <div class="tw"><table class="stack"><thead><tr><th>الجلسة</th><th>الدورة</th><th>التاريخ</th><th>النوع</th><th>الحالة</th></tr></thead><tbody id="attT"></tbody></table></div>
  </div>
</section>
