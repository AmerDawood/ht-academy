{{-- التقارير المالية --}}
<section class="view" id="v-reports">
  <div class="ph"><div><h2>التقارير المالية</h2><p>الإيرادات حسب الشهر والدورة والتصنيف</p></div>
    <div class="acts"><select class="sel" aria-label="الفترة" id="rPer"><option>سنة 2026</option><option>آخر 6 شهور</option><option>هذا الشهر</option></select><button class="btn b-o" data-toast="تحميل التقرير PDF (نموذج للعرض)."><x-icon name="download" />PDF</button><button class="btn b-o" data-toast="تحميل التقرير Excel (نموذج للعرض)."><x-icon name="download" />Excel</button></div></div>
  <div class="g k" id="rK"></div>
  <div class="g" style="margin-top:18px">
    <div class="card s8" style="--d:120ms"><div class="ch"><h3><x-icon name="chart" />الإيرادات الشهرية (₪)</h3></div><div class="chart" id="rChart"></div></div>
    <div class="card s4" style="--d:180ms"><div class="ch"><h3><x-icon name="calendar" />إيرادات هذا الأسبوع</h3></div><div class="chart" id="wChart" style="height:260px"></div></div>
  </div>
  <div class="g" style="margin-top:18px">
    <div class="card s6" style="--d:220ms"><div class="ch"><h3><x-icon name="layers" />الإيراد حسب الدورة</h3></div><div class="hbars" id="byC"></div></div>
    <div class="card s6" style="--d:260ms"><div class="ch"><h3><x-icon name="grid" />الإيراد حسب التصنيف</h3></div><div class="hbars" id="byCat"></div>
      <div class="ch" style="margin:22px 0 10px"><h3><x-icon name="pay" />طرق الدفع</h3></div><div class="hbars" id="byM"></div></div>
  </div>
</section>
