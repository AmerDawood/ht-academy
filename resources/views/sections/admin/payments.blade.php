{{-- المدفوعات --}}
<section class="view" id="v-payments">
  <div class="ph"><div><h2>المدفوعات</h2><p>كل الفواتير والدفعات، وسجّل أي دفعة نقدية أو تحويل</p></div>
    <div class="acts"><button class="btn b-o" data-toast="تصدير المدفوعات Excel (نموذج للعرض)."><x-icon name="download" />تصدير</button><button class="btn b-p" data-act="new-pay"><x-icon name="plus" />تسجيل دفعة</button></div></div>
  <div class="g k" id="pK"></div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="tbar">
      <div class="chips" id="pSt"><button class="chip" aria-pressed="true" data-f="all">الكل</button><button class="chip" aria-pressed="false" data-f="paid">مدفوعة</button><button class="chip" aria-pressed="false" data-f="due">مستحقة</button><button class="chip" aria-pressed="false" data-f="late">متأخرة</button></div>
      <label class="srch" for="pQ"><x-icon name="search" /><input id="pQ" type="search" placeholder="رقم الفاتورة أو اسم الطالب" autocomplete="off"></label>
    </div>
    <div class="tw"><table class="stack"><thead><tr><th>الفاتورة</th><th>الطالب</th><th>الدورة</th><th>المبلغ</th><th>طريقة الدفع</th><th>التاريخ</th><th>الحالة</th><th></th></tr></thead><tbody id="pT"></tbody></table></div>
  </div>
</section>
