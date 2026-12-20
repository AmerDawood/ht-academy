{{-- القائمة الجانبية للوحة الطالب (روابط الأقسام بتنبني من resources/js/dashboard/data.js → VIEWS) --}}
<aside class="sb" id="sb" aria-label="القائمة الجانبية">
  <button class="x" id="sbx" aria-label="إغلاق القائمة"><x-icon name="x" /></button>
  <a class="logo" href="#overview"><img src="{{ asset('assets/img/logo-horizontal-white.png') }}" alt="أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي"></a>
  <h6>التعلّم</h6>
  <nav id="nav1"></nav>
  <h6>حسابي</h6>
  <nav id="nav2"></nav>
  <div class="help">
    <b>تحتاج مساعدة؟</b>
    <p>فريق الأكاديمية ومدرّبك جاهزين يردّوا على أسئلتك.</p>
    <a class="btn b-m b-s" href="#support"><x-icon name="chat" />تواصل معنا</a>
  </div>
  <div class="me">
    @php $student = auth()->user(); @endphp
    <span class="av">{{ \App\Support\AdminData::initials($student?->name ?? '') }}</span>
    <span><b>{{ $student?->name }}</b><small class="en" style="direction:ltr">{{ $student?->email }}</small></span>
    <form method="post" action="{{ route('logout') }}" style="margin-inline-start:auto">@csrf<button type="submit" aria-label="تسجيل الخروج" title="تسجيل الخروج"><x-icon name="logout" /></button></form>
  </div>
</aside>
