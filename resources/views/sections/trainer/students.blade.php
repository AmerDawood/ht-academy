{{-- لوحة المدرّب: طلاب دوراته (الإنجاز، المهام، آخر نشاط). الضغط على طالب بيفتح تفاصيله --}}
<section class="view" id="v-students">
  <div class="ph"><div><h2>{{ __('طلابي') }}</h2><p>{{ __('تابع إنجاز كل طالب بدوراتك وتسليماته. اضغط على أي طالب لتفاصيله.') }}</p></div></div>
  <div class="g k" id="tsK"></div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="tbar">
      <div class="chips" id="tsSt"></div>
      <select class="sel" id="tsC" aria-label="{{ __('الدورة') }}"></select>
      <label class="srch" for="tsQ"><x-icon name="search" /><input id="tsQ" type="search" placeholder="{{ __('اسم الطالب أو رقمه') }}" autocomplete="off"></label>
    </div>
    <div class="tw"><table class="stack"><thead><tr><th>{{ __('الطالب') }}</th><th>{{ __('الدورة') }}</th><th>{{ __('الإنجاز') }}</th><th>{{ __('المهام المسلّمة') }}</th><th>{{ __('آخر نشاط') }}</th><th>{{ __('الحالة') }}</th><th></th></tr></thead><tbody id="tsT"></tbody></table></div>
  </div>
</section>
