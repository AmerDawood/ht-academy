{{-- المدفوعات --}}
<section class="view" id="v-payments">
  <div class="ph"><div><h2>{{ __('المدفوعات') }}</h2><p>{{ __('كل الفواتير والدفعات، وسجّل أي دفعة نقدية أو تحويل') }}</p></div>
    <div class="acts"><button class="btn b-o" data-toast="{{ __('تصدير المدفوعات Excel (نموذج للعرض).') }}"><x-icon name="download" />{{ __('تصدير') }}</button><button class="btn b-p" data-act="new-pay"><x-icon name="plus" />{{ __('تسجيل دفعة') }}</button></div></div>
  <div class="g k" id="pK"></div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="tbar">
      <div class="chips" id="pSt"><button class="chip" aria-pressed="true" data-f="all">{{ __('الكل') }}</button><button class="chip" aria-pressed="false" data-f="paid">{{ __('مدفوعة') }}</button><button class="chip" aria-pressed="false" data-f="due">{{ __('مستحقة') }}</button><button class="chip" aria-pressed="false" data-f="late">{{ __('متأخرة') }}</button></div>
      <label class="srch" for="pQ"><x-icon name="search" /><input id="pQ" type="search" placeholder="{{ __('رقم الفاتورة أو اسم الطالب') }}" autocomplete="off"></label>
    </div>
    <div class="tw"><table class="stack"><thead><tr><th>{{ __('الفاتورة') }}</th><th>{{ __('الطالب') }}</th><th>{{ __('الدورة') }}</th><th>{{ __('المبلغ') }}</th><th>{{ __('طريقة الدفع') }}</th><th>{{ __('التاريخ') }}</th><th>{{ __('الحالة') }}</th><th></th></tr></thead><tbody id="pT"></tbody></table></div>
  </div>
</section>
