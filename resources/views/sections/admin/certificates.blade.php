{{-- الشهادات --}}
<section class="view" id="v-certificates">
  <div class="ph"><div><h2>{{ __('الشهادات') }}</h2><p>{{ __('إصدار الشهادات ورقم التحقق الإلكتروني') }}</p></div>
    <div class="acts"><button class="btn b-p" data-act="new-cert"><x-icon name="award" />{{ __('إصدار شهادة') }}</button></div></div>
  <div class="card"><div class="tw"><table class="stack"><thead><tr><th>{{ __('رقم الشهادة') }}</th><th>{{ __('الطالب') }}</th><th>{{ __('الدورة') }}</th><th>{{ __('التاريخ') }}</th><th>{{ __('الحالة') }}</th><th></th></tr></thead><tbody id="certT"></tbody></table></div></div>
</section>
