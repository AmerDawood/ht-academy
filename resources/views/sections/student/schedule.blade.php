{{-- الجدول --}}
<section class="view" id="v-schedule">
  <div class="g">
    <div class="card s8">
      <div class="ch"><h3><x-icon name="calendar" />أسبوع 20 – 25 ديسمبر</h3><span class="pill nv">الأسبوع الحالي</span></div>
      <div class="week" id="week"></div>
      <div class="tl" id="tl"></div>
    </div>
    <div class="s4" style="display:flex;flex-direction:column;gap:18px">
      <div class="card" style="--d:80ms">
        <div class="ch"><h3><x-icon name="info" />دليل الألوان</h3></div>
        <div class="lst">
          <div class="li"><span class="pill">نظري</span><div class="bd"><small>محاضرة في القاعة أو المنصة</small></div></div>
          <div class="li"><span class="pill nv">عملي</span><div class="bd"><small>تدريب في مختبر المهارات</small></div></div>
          <div class="li"><span class="pill wr">اختبار</span><div class="bd"><small>تقييم نظري أو عملي</small></div></div>
        </div>
      </div>
      <div class="card" style="--d:140ms">
        <div class="ch"><h3><x-icon name="bell" />التذكيرات</h3></div>
        <div class="tg"><div><p>تذكير قبل الجلسة بساعة</p><small>إشعار على الجوال والبريد</small></div><input class="sw" type="checkbox" id="rem1" checked aria-label="تذكير قبل الجلسة بساعة"></div>
        <div class="tg"><div><p>ملخص الأسبوع كل سبت</p><small>جدولك كامل برسالة وحدة</small></div><input class="sw" type="checkbox" id="rem2" aria-label="ملخص الأسبوع كل سبت"></div>
      </div>
    </div>
  </div>
</section>
