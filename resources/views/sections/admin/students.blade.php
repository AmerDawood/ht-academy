{{-- الطلاب --}}
<section class="view" id="v-students">
  <div class="ph"><div><h2>الطلاب</h2><p>تابع حالة كل طالب، إنجازه ودفعاته. اضغط على أي طالب لتفاصيله.</p></div>
    <div class="acts"><button class="btn b-o" data-toast="تصدير قائمة الطلاب Excel (نموذج للعرض)."><x-icon name="download" />تصدير</button><button class="btn b-p" data-act="new-student"><x-icon name="plus" />إضافة طالب</button></div></div>
  <div class="g k" id="sK"></div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="tbar">
      <div class="chips" id="sSt"></div>
      <select class="sel" id="sC" aria-label="الدورة"></select>
      <label class="srch" for="sQ"><x-icon name="search" /><input id="sQ" type="search" placeholder="اسم الطالب أو رقمه" autocomplete="off"></label>
    </div>
    <div class="tw"><table class="stack"><thead><tr><th>الطالب</th><th>الدورة</th><th>الإنجاز</th><th>الدفع</th><th>الحالة</th><th></th></tr></thead><tbody id="sT"></tbody></table></div>
  </div>
</section>
