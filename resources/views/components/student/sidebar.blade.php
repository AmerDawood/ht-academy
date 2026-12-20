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
    <span class="av">أح</span>
    <span><b>أحمد خالد</b><small>رقم الطالب <span class="en">HT-24017</span></small></span>
    <button aria-label="تسجيل الخروج" data-toast="هذا نموذج للعرض، تسجيل الخروج غير مفعّل."><x-icon name="logout" /></button>
  </div>
</aside>
