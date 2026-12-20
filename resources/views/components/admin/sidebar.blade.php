{{-- القائمة الجانبية للوحة الإدارة (روابط الأقسام بتنبني من resources/js/admin/data.js → VIEWS و GROUPS) --}}
<aside class="sb" id="sb" aria-label="القائمة الجانبية">
  <button class="x" id="sbx" aria-label="إغلاق القائمة"><x-icon name="x" /></button>
  <a class="logo" href="#overview"><img src="{{ asset('assets') }}/img/logo-horizontal-white.png" alt="أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي"><span class="role">لوحة الإدارة</span></a>
  <div id="navs"></div>
  <div class="help">
    <b>الموقع العام</b>
    <p>شوف التغييرات اللي نشرتها كما يراها الزوار.</p>
    <a class="btn b-m b-s" href="#" data-toast="فتح الموقع بتبويب جديد (نموذج للعرض)."><x-icon name="globe" />فتح الموقع</a>
  </div>
  <div class="me">
    <span class="av">حط</span>
    <span><b>حسن الطهراوي</b><small>مدير عام</small></span>
    <a class="out" href="{{ route('admin.login') }}" aria-label="تسجيل الخروج" title="تسجيل الخروج"><x-icon name="logout" /></a>
  </div>
</aside>
