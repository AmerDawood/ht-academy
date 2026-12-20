{{-- إعدادات الموقع --}}
<section class="view" id="v-settings">
  <div class="ph"><div><h2>الإعدادات</h2><p>بيانات الأكاديمية والتواصل والمشرفين</p></div></div>
  <div class="g">
    <form class="card s7 fm" data-save>
      <div class="ch full" style="margin:0"><h3><x-icon name="info" />بيانات الأكاديمية</h3></div>
      <label class="f full">اسم الأكاديمية<input value="أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي"></label>
      <label class="f">رقم الهاتف<input class="en" value="+970 59 000 0000" dir="ltr"></label>
      <label class="f">واتساب<input class="en" value="+970 59 000 0000" dir="ltr"></label>
      <label class="f">البريد الإلكتروني<input class="en" value="info@htacademy.ps" dir="ltr"></label>
      <label class="f">العنوان<input value="غزة، فلسطين"></label>
      <label class="f full">ساعات الدوام<input value="السبت إلى الخميس، 9:00 ص حتى 5:00 م"></label>
      <label class="f">العملة<select><option>شيكل (₪)</option><option>دولار ($)</option><option>دينار (JD)</option></select></label>
      <label class="f">لغة الموقع<select><option>العربية</option></select></label>
      <div class="full" style="display:flex;justify-content:flex-end"><button class="btn b-p"><x-icon name="check" />حفظ</button></div>
    </form>
    <div class="s5" style="display:flex;flex-direction:column;gap:18px">
      <div class="card">
        <div class="ch"><h3><x-icon name="shield" />المشرفون والصلاحيات</h3><button class="lnk" data-act="new-admin"><x-icon name="plus" />إضافة</button></div>
        <div class="lst" id="admins"></div>
      </div>
      <div class="card">
        <div class="ch"><h3><x-icon name="bell" />الإشعارات</h3></div>
        <div class="tg"><div><p>طلب تسجيل جديد</p><small>إيميل وإشعار باللوحة</small></div><input class="sw" type="checkbox" checked aria-label="طلب تسجيل جديد"></div>
        <div class="tg"><div><p>دفعة متأخرة</p><small>تذكير يومي</small></div><input class="sw" type="checkbox" checked aria-label="دفعة متأخرة"></div>
        <div class="tg"><div><p>رسالة من نموذج التواصل</p><small>إيميل فوري</small></div><input class="sw" type="checkbox" aria-label="رسالة تواصل"></div>
      </div>
    </div>
  </div>
</section>
