{{-- محتوى الموقع: أقسام الصفحة (ترتيب/إظهار) + محرر القسم المختار --}}
<section class="view" id="v-content">
  <div class="ph"><div><h2>محتوى الصفحة الرئيسية</h2><p>تحكّم كامل بالنصوص والروابط والصور والأرقام الظاهرة في الموقع</p></div>
    <div class="acts"><a class="btn b-o" id="previewSite" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="globe" />معاينة الموقع</a><button class="btn b-t" id="publish" disabled><x-icon name="send" />نشر التغييرات</button></div></div>
  <div class="card pubbar">
    <span class="when"><x-icon name="clock" /><span id="pubWhen">آخر نشر: 20 ديسمبر 2026، 10:24 ص بواسطة حسن الطهراوي</span></span>
    <div class="st"><span class="pill ok" id="pubSt">كل التغييرات منشورة</span><button class="lnk" id="revert" hidden><x-icon name="undo" />تراجع عن التغييرات</button></div>
  </div>
  <div class="ce">
    <div class="card secs">
      <h3>أقسام الصفحة</h3><small>اسحب لإعادة الترتيب، وفعّل أو أخفِ أي قسم</small>
      <div class="sortl" id="secList"></div>
    </div>
    <div>
      <div class="card" style="padding:12px;margin-bottom:18px;display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <div class="tabs" id="edMode"><button aria-pressed="true" data-m="one">قسم واحد</button><button aria-pressed="false" data-m="all">كل الأقسام</button></div>
        <span class="pv-strip" style="margin-inline-start:auto"><x-icon name="info" />التغييرات بتنحفظ تلقائيًا، وبتظهر بالموقع بعد ما تضغط نشر</span>
      </div>
      <div id="editor"></div>
    </div>
  </div>
</section>
