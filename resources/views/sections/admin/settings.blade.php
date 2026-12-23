{{-- إعدادات الموقع --}}
<section class="view" id="v-settings">
  <div class="ph"><div><h2>{{ __('الإعدادات') }}</h2><p>{{ __('بيانات الأكاديمية والتواصل والمشرفين') }}</p></div></div>
  <div class="g">
    <form class="card s7 fm" id="setForm" data-save>
      <div class="ch full" style="margin:0"><h3><x-icon name="info" />{{ __('بيانات الأكاديمية والتواصل') }}</h3><small class="muted" style="font-size:12.5px">{{ __('بتظهر بالفوتر وصفحة تواصل معنا') }}</small></div>
      <label class="f full">{{ __('اسم الأكاديمية') }}<input name="full_name" value="أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي"></label>
      <label class="f">{{ __('رقم الهاتف') }}<input name="phone" class="en" value="+970 59 000 0000" dir="ltr"></label>
      <label class="f">{{ __('واتساب') }}<input name="whatsapp" class="en" value="+970 59 000 0000" dir="ltr"></label>
      <label class="f">{{ __('البريد الإلكتروني') }}<input name="email" type="email" class="en" value="info@htacademy.ps" dir="ltr"></label>
      <label class="f">{{ __('العنوان') }}<input name="address" value="غزة، فلسطين"></label>
      <label class="f full">{{ __('ساعات الدوام') }}<input name="hours" value="السبت إلى الخميس، 9:00 ص حتى 5:00 م"></label>
      <label class="f">{{ __('العملة') }}<select name="currency"><option value="شيكل (₪)">{{ __('شيكل (₪)') }}</option></select></label>
      <label class="f full">{{ __('تعليمات الدفع') }}<textarea name="payment" rows="3" placeholder="{{ __('مثلًا: اسم البنك ورقم الحساب أو المحفظة، وكيف يرفع الطالب الإشعار') }}"></textarea><small class="muted" style="font-weight:400;font-size:12.5px">{{ __('بتظهر للطالب لما يقدّم على دورة ويرفع إشعار الدفع') }}</small></label>
            <div class="full" style="display:flex;justify-content:flex-end"><button class="btn b-p"><x-icon name="check" />{{ __('حفظ') }}</button></div>
    </form>
    <div class="s5" style="display:flex;flex-direction:column;gap:18px">
      <div class="card">
        <div class="ch"><h3><x-icon name="shield" />{{ __('المشرفون والصلاحيات') }}</h3><button class="lnk" data-act="new-admin"><x-icon name="plus" />{{ __('إضافة') }}</button></div>
        <div class="lst" id="admins"></div>
      </div>
      <div class="card">
        <div class="ch"><h3><x-icon name="bell" />{{ __('الإشعارات') }}</h3></div>
        <div class="tg"><div><p>{{ __('طلب تسجيل جديد') }}</p><small>{{ __('إيميل وإشعار باللوحة') }}</small></div><input class="sw" type="checkbox" checked aria-label="{{ __('طلب تسجيل جديد') }}"></div>
        <div class="tg"><div><p>{{ __('دفعة متأخرة') }}</p><small>{{ __('تذكير يومي') }}</small></div><input class="sw" type="checkbox" checked aria-label="{{ __('دفعة متأخرة') }}"></div>
        <div class="tg"><div><p>{{ __('رسالة من نموذج التواصل') }}</p><small>{{ __('إيميل فوري') }}</small></div><input class="sw" type="checkbox" aria-label="{{ __('رسالة تواصل') }}"></div>
      </div>
    </div>
  </div>
</section>
