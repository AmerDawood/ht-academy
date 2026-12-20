{{-- نظرة عامة --}}
<section class="view" id="v-overview">
  <div class="g">
    <div class="card wel s12">
      <svg class="ecg" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 70 H380 l18 -26 16 52 22 -92 20 116 16 -50 H700 l14 -18 14 30 14 -12 H1200"/></svg>
      <div class="tx">
        <span class="tag">الأسبوع الثالث من خطتك</span>
        <h2>أهلاً بعودتك يا {{ explode(' ', trim(auth()->user()?->name ?? ''))[0] }}،<br><mark>تقدّمك ممتاز</mark></h2>
        <p>أنهيت 68% من خطتك التدريبية. باقي درسين وبتخلّص وحدة الإنعاش القلبي الرئوي.</p>
        <div class="acts">
          <a class="btn b-m" href="#courses"><x-icon name="play" />تابع التعلّم</a>
          <a class="btn b-g" href="#schedule"><x-icon name="calendar" />جدولي</a>
        </div>
      </div>
      <div class="ring" data-p="68"><svg viewBox="0 0 140 140"><circle class="tr" cx="70" cy="70" r="60"/><circle class="vl" cx="70" cy="70" r="60"/></svg><div><b class="en">68%</b><small>من خطتك</small></div></div>
    </div>
  </div>

  <div class="g k" style="margin-top:18px" id="stats"></div>

  <div class="g" style="margin-top:18px">
    <div class="card s8" style="--d:120ms">
      <div class="ch"><h3><x-icon name="layers" />دوراتي الحالية</h3><a class="lnk" href="#courses">كل الدورات<x-icon name="arrow-l" style="width:16px" /></a></div>
      <div class="crs" id="ovCourses"></div>
    </div>
    <div class="card s4" style="--d:180ms">
      <div class="ch"><h3><x-icon name="chart" />نشاطك هالأسبوع</h3><span class="pill">ساعات</span></div>
      <div class="act" id="act"></div>
      <div class="sum"><div><b class="en">11.5</b><small>ساعة تعلّم</small></div><div><b class="en">+18%</b><small>عن الأسبوع الماضي</small></div></div>
    </div>
  </div>

</section>
