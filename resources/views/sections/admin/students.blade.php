{{-- الطلاب --}}
<section class="view" id="v-students">
  <div class="ph"><div><h2>{{ __('الطلاب') }}</h2><p>{{ __('تابع حالة كل طالب، إنجازه ودفعاته. اضغط على أي طالب لتفاصيله.') }}</p></div>
    <div class="acts"><button class="btn b-o" data-toast="{{ __('تصدير قائمة الطلاب Excel (نموذج للعرض).') }}"><x-icon name="download" />{{ __('تصدير') }}</button><button class="btn b-p" data-act="new-student"><x-icon name="plus" />{{ __('إضافة طالب') }}</button></div></div>
  <div class="g k" id="sK"></div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="tbar">
      <div class="chips" id="sSt"></div>
      <select class="sel" id="sC" aria-label="{{ __('الدورة') }}"></select>
      <label class="srch" for="sQ"><x-icon name="search" /><input id="sQ" type="search" placeholder="{{ __('اسم الطالب أو رقمه') }}" autocomplete="off"></label>
    </div>
    <div class="tw"><table class="stack"><thead><tr><th>{{ __('الطالب') }}</th><th>{{ __('الدورة') }}</th><th>{{ __('الإنجاز') }}</th><th>{{ __('الدفع') }}</th><th>{{ __('الحالة') }}</th><th></th></tr></thead><tbody id="sT"></tbody></table></div>
  </div>
</section>
