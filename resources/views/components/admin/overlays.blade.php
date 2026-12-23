{{-- نافذة منبثقة عامة (إضافة/تعديل) + لوحة جانبية لتفاصيل الطالب --}}
<div class="md" id="md" role="dialog" aria-modal="true" aria-labelledby="mdT">
  <div class="box"><header><h3 id="mdT"></h3><button class="ia" data-close aria-label="{{ __('إغلاق') }}"><x-icon name="x" /></button></header>
    <form id="mdF" class="fm"></form></div>
</div>
<div class="mscrim" id="dwS"></div>
<aside class="dw" id="dw" aria-label="{{ __('تفاصيل الطالب') }}"><header><h3>{{ __('تفاصيل الطالب') }}</h3><button class="ia" data-close aria-label="{{ __('إغلاق') }}"><x-icon name="x" /></button></header><div class="in" id="dwB"></div></aside>
