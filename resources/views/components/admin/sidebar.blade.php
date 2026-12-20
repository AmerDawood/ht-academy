{{-- القائمة الجانبية للوحة الإدارة (روابط الأقسام بتنبني من resources/js/admin/data.js → VIEWS و GROUPS) --}}
@php $admin = auth('admin')->user(); @endphp
<aside class="sb" id="sb" aria-label="القائمة الجانبية">
  <button class="x" id="sbx" aria-label="إغلاق القائمة"><x-icon name="x" /></button>
  <a class="logo" href="#overview"><img src="{{ asset('assets') }}/img/logo-horizontal-white.png" alt="أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي"><span class="role">لوحة الإدارة</span></a>
  <div id="navs"></div>
  <div class="help">
    <b>الموقع العام</b>
    <p>شوف التغييرات اللي نشرتها كما يراها الزوار.</p>
    <a class="btn b-m b-s" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="globe" />فتح الموقع</a>
  </div>
  <div class="me">
    <span class="av">{{ \App\Support\AdminData::initials($admin?->name ?? '') }}</span>
    <span><b>{{ $admin?->name }}</b><small>{{ $admin?->role }}</small></span>
    <form method="post" action="{{ route('admin.logout') }}" class="out-f">@csrf<button type="submit" aria-label="تسجيل الخروج" title="تسجيل الخروج"><x-icon name="logout" /></button></form>
  </div>
</aside>
