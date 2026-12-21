{{-- إعدادات الموقع --}}
<section class="view" id="v-settings">
  <div class="ph"><div><h2>الإعدادات</h2><p>بيانات الأكاديمية والتواصل والمشرفين</p></div></div>
  <div class="g">
    <form class="card s7 fm" id="setForm" data-save>
      <div class="ch full" style="margin:0"><h3><x-icon name="info" />بيانات الأكاديمية والتواصل</h3><small class="muted" style="font-size:12.5px">بتظهر بالفوتر وصفحة تواصل معنا</small></div>
      <label class="f full">اسم الأكاديمية<input name="full_name" value="أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي"></label>
      <label class="f">رقم الهاتف<input name="phone" class="en" value="+970 59 000 0000" dir="ltr"></label>
      <label class="f">واتساب<input name="whatsapp" class="en" value="+970 59 000 0000" dir="ltr"></label>
      <label class="f">البريد الإلكتروني<input name="email" type="email" class="en" value="info@htacademy.ps" dir="ltr"></label>
      <label class="f">العنوان<input name="address" value="غزة، فلسطين"></label>
      <label class="f full">ساعات الدوام<input name="hours" value="السبت إلى الخميس، 9:00 ص حتى 5:00 م"></label>
      <label class="f">العملة<select name="currency"><option>شيكل (₪)</option></select></label>
      <label class="f full">تعليمات الدفع<textarea name="payment" rows="3" placeholder="مثلًا: اسم البنك ورقم الحساب أو المحفظة، وكيف يرفع الطالب الإشعار"></textarea><small class="muted" style="font-weight:400;font-size:12.5px">بتظهر للطالب لما يقدّم على دورة ويرفع إشعار الدفع</small></label>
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
