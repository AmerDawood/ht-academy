{{-- الدورات: قائمة + فلترة + إضافة --}}
<section class="view" id="v-courses">
  <div class="ph"><div><h2>{{ __('الدورات') }}</h2><p>{{ __('أضف دورة، عدّل تفاصيلها، وادخل عليها لتضيف الدروس والمهام والملفات') }}</p></div>
    <div class="acts"><button class="btn b-p" data-act="new-course"><x-icon name="plus" />{{ __('إضافة دورة') }}</button></div></div>
  <div class="g k" id="cK"></div>
  <div class="card ctbar" style="margin-top:18px;--d:160ms">
    <div class="tbar">
      <div class="chips" id="cSt"><button class="chip" aria-pressed="true" data-f="all">{{ __('الكل') }}</button><button class="chip" aria-pressed="false" data-f="published">{{ __('منشورة') }}</button><button class="chip" aria-pressed="false" data-f="draft">{{ __('مسودة') }}</button><button class="chip" aria-pressed="false" data-f="closed">{{ __('التسجيل مغلق') }}</button></div>
      <select class="sel" id="cCat" aria-label="{{ __('التصنيف') }}"></select>
      <label class="srch" for="cQ"><x-icon name="search" /><input id="cQ" type="search" placeholder="{{ __('ابحث باسم الدورة') }}" autocomplete="off"></label>
    </div>
  </div>
  {{-- بطاقة لكل دورة (نفس شكل بطاقات لوحة المدرّب) مع النسخ والحذف --}}
  <div class="tcs" id="cT" style="margin-top:18px"></div>
</section>
