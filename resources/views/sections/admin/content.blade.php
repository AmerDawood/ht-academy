{{-- محتوى الموقع: أقسام الصفحة (ترتيب/إظهار) + محرر القسم المختار --}}
<section class="view" id="v-content">
  <div class="ph"><div><h2>{{ __('محتوى الصفحة الرئيسية') }}</h2><p>{{ __('تحكّم كامل بالنصوص والروابط والصور والأرقام الظاهرة في الموقع') }}</p></div>
    <div class="acts"><a class="btn b-o" id="previewSite" href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="globe" />{{ __('معاينة الموقع') }}</a><button class="btn b-t" id="publish" disabled><x-icon name="send" />{{ __('نشر التغييرات') }}</button></div></div>
  <div class="card pubbar">
    <span class="when"><x-icon name="clock" /><span id="pubWhen">{{ __('آخر نشر: 20 ديسمبر 2026، 10:24 ص بواسطة حسن الطهراوي') }}</span></span>
    <div class="st"><span class="pill ok" id="pubSt">{{ __('كل التغييرات منشورة') }}</span><button class="lnk" id="revert" hidden><x-icon name="undo" />{{ __('تراجع عن التغييرات') }}</button></div>
  </div>
  <div class="ce">
    <div class="card secs">
      <h3>{{ __('أقسام الصفحة') }}</h3><small>{{ __('اسحب لإعادة الترتيب، وفعّل أو أخفِ أي قسم') }}</small>
      <div class="sortl" id="secList"></div>
    </div>
    <div>
      <div class="card" style="padding:12px;margin-bottom:18px;display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <div class="tabs" id="edMode"><button aria-pressed="true" data-m="one">{{ __('قسم واحد') }}</button><button aria-pressed="false" data-m="all">{{ __('كل الأقسام') }}</button></div>
        <span class="pv-strip" style="margin-inline-start:auto"><x-icon name="info" />{{ __('التغييرات بتنحفظ تلقائيًا، وبتظهر بالموقع بعد ما تضغط نشر') }}</span>
      </div>
      <div id="editor"></div>
    </div>
  </div>
</section>
