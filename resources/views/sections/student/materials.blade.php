{{-- المواد --}}
<section class="view" id="v-materials">
  <div class="chips" id="mFilter"></div>
  <div class="g">
    <div class="card s8"><div class="ch"><h3><x-icon name="book" />مواد الدورة</h3><span class="pill" id="mCount"></span></div><div class="lst" id="mList"></div></div>
    <div class="card s4" style="--d:80ms">
      <div class="ch"><h3><x-icon name="play" />آخر فيديو شاهدته</h3></div>
      <div style="position:relative;border-radius:16px;overflow:hidden;aspect-ratio:16/10">
        <img src="{{ asset('assets/img/photos/10-s.webp') }}" alt="" style="width:100%;height:100%;object-fit:cover">
        <div style="position:absolute;inset:0;background:linear-gradient(180deg,transparent 30%,rgba(14,61,82,.85));display:flex;align-items:flex-end;padding:14px;color:#fff;gap:10px">
          <button class="ibtn" style="background:var(--mint);border:0;color:var(--nv);border-radius:50%" aria-label="تشغيل" data-toast="تشغيل الفيديو (نموذج للعرض)."><x-icon name="play-f" /></button>
          <div><b style="display:block">ضغطات الصدر للبالغين</b><small style="opacity:.85">الدرس 7 · باقي 6 دقائق</small></div>
        </div>
      </div>
      <div class="bar" style="margin-top:12px"><i data-w="72"></i></div>
    </div>
  </div>
</section>
