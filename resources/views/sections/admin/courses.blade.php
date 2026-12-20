{{-- الدورات: قائمة + فلترة + إضافة --}}
<section class="view" id="v-courses">
  <div class="ph"><div><h2>الدورات</h2><p>أضف دورة، عدّل تفاصيلها، وادخل عليها لتضيف الدروس والمهام والملفات</p></div>
    <div class="acts"><button class="btn b-p" data-act="new-course"><x-icon name="plus" />إضافة دورة</button></div></div>
  <div class="g k" id="cK"></div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="tbar">
      <div class="chips" id="cSt"><button class="chip" aria-pressed="true" data-f="all">الكل</button><button class="chip" aria-pressed="false" data-f="published">منشورة</button><button class="chip" aria-pressed="false" data-f="draft">مسودة</button><button class="chip" aria-pressed="false" data-f="closed">التسجيل مغلق</button></div>
      <select class="sel" id="cCat" aria-label="التصنيف"></select>
      <label class="srch" for="cQ"><x-icon name="search" /><input id="cQ" type="search" placeholder="ابحث باسم الدورة" autocomplete="off"></label>
    </div>
    <div class="tw"><table class="stack"><thead><tr><th>الدورة</th><th>التصنيف</th><th>المدرّب</th><th>الطلاب</th><th>السعر</th><th>الحالة</th><th></th></tr></thead><tbody id="cT"></tbody></table></div>
  </div>
</section>
