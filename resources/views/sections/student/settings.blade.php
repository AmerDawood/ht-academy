{{-- الإعدادات --}}
<section class="view" id="v-settings">
  <div class="g">
    <div class="card s7">
      <div class="ch"><h3><x-icon name="user" />بياناتي</h3></div>
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px">@php($me = auth()->user())<span class="av" style="width:64px;height:64px;font-size:20px">{{ \App\Support\AdminData::initials($me?->name ?? '') }}</span><div><b style="color:var(--head)">{{ $me?->name }}</b><p class="muted" style="font-size:13px">طالب منذ {{ $me?->created_at ? \App\Support\AdminData::date($me->created_at) : "" }}</p></div><button class="btn b-o b-s" style="margin-inline-start:auto" data-toast="تغيير الصورة غير مفعّل في النموذج.">تغيير الصورة</button></div>
      <form class="fm" id="setForm">
        <label class="f">الاسم الكامل<input id="sName" value="{{ $me?->name }}"></label>
        <label class="f">رقم الجوال<input id="sPhone" class="en" style="text-align:right" value="{{ $me?->phone }}" inputmode="tel"></label>
        <label class="f">البريد الإلكتروني<input id="sMail" class="en" style="text-align:right" value="{{ $me?->email }}" type="email"></label>
        <label class="f">المدينة<select id="sCity"><option>غزة</option><option>خانيونس</option><option>رفح</option><option>دير البلح</option><option>جباليا</option></select></label>
        <div class="full"><button class="btn b-p" type="submit">حفظ التغييرات</button></div>
      </form>
    </div>
    <div class="s5" style="display:flex;flex-direction:column;gap:18px">
      <div class="card" style="--d:80ms">
        <div class="ch"><h3><x-icon name="bell" />الإشعارات</h3></div>
        <div class="tg"><div><p>مواعيد الجلسات</p><small>تذكير قبل كل جلسة</small></div><input class="sw" type="checkbox" id="n1" checked aria-label="مواعيد الجلسات"></div>
        <div class="tg"><div><p>النتائج والدرجات</p><small>أول ما تنزل نتيجتك</small></div><input class="sw" type="checkbox" id="n2" checked aria-label="النتائج والدرجات"></div>
        <div class="tg"><div><p>إعلانات الأكاديمية</p><small>دورات جديدة وفعاليات</small></div><input class="sw" type="checkbox" id="n3" aria-label="إعلانات الأكاديمية"></div>
        <div class="tg"><div><p>رسائل واتساب</p><small>بالإضافة للبريد</small></div><input class="sw" type="checkbox" id="n4" checked aria-label="رسائل واتساب"></div>
      </div>
      <div class="card" style="--d:140ms">
        <div class="ch"><h3><x-icon name="lock" />الأمان</h3></div>
        <div class="tg"><div><p>كلمة المرور</p><small>آخر تغيير قبل 3 شهور</small></div><button class="btn b-o b-s" data-toast="تغيير كلمة المرور غير مفعّل في النموذج.">تغيير</button></div>
        <div class="tg"><div><p>الأجهزة المسجّلة</p><small>جهازين</small></div><button class="btn b-o b-s" data-toast="إدارة الأجهزة غير مفعّلة في النموذج.">عرض</button></div>
      </div>
    </div>
  </div>
</section>
