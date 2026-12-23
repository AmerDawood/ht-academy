{{-- الدورات: قائمة + فلترة + إضافة --}}
<section class="view" id="v-courses">
  <div class="ph"><div><h2>{{ __('الدورات') }}</h2><p>{{ __('أضف دورة، عدّل تفاصيلها، وادخل عليها لتضيف الدروس والمهام والملفات') }}</p></div>
    <div class="acts"><button class="btn b-p" data-act="new-course"><x-icon name="plus" />{{ __('إضافة دورة') }}</button></div></div>
  <div class="g k" id="cK"></div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="tbar">
      <div class="chips" id="cSt"><button class="chip" aria-pressed="true" data-f="all">{{ __('الكل') }}</button><button class="chip" aria-pressed="false" data-f="published">{{ __('منشورة') }}</button><button class="chip" aria-pressed="false" data-f="draft">{{ __('مسودة') }}</button><button class="chip" aria-pressed="false" data-f="closed">{{ __('التسجيل مغلق') }}</button></div>
      <select class="sel" id="cCat" aria-label="{{ __('التصنيف') }}"></select>
      <label class="srch" for="cQ"><x-icon name="search" /><input id="cQ" type="search" placeholder="{{ __('ابحث باسم الدورة') }}" autocomplete="off"></label>
    </div>
    <div class="tw"><table class="stack"><thead><tr><th>{{ __('الدورة') }}</th><th>{{ __('التصنيف') }}</th><th>{{ __('المدرّب') }}</th><th>{{ __('الطلاب') }}</th><th>{{ __('السعر') }}</th><th>{{ __('الحالة') }}</th><th></th></tr></thead><tbody id="cT"></tbody></table></div>
  </div>
</section>
