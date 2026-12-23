{{-- الأكثر طلبًا: كاروسيل بالعرض، بيتعبى من resources/js/pages/home.js --}}
<section class="trend">
    <div class="wrap">
        <x-section-head :title="$c['f']['title']" />
        <div class="rowx" id="trend" tabindex="0" aria-label="{{ __('الدورات الأكثر طلبًا') }}"></div>
        <div class="rnav rv">
            <button data-d="p" aria-label="{{ __('السابق') }}" style="transform:rotate({{ \App\Support\Lang::isEn() ? 90 : -90 }}deg)"><x-icon name="chev" /></button>
            <button data-d="n" aria-label="{{ __('التالي') }}" style="transform:rotate({{ \App\Support\Lang::isEn() ? -90 : 90 }}deg)"><x-icon name="chev" /></button>
        </div>
        <x-announcement />
    </div>
</section>
