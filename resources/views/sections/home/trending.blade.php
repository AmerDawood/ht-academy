{{-- الأكثر طلبًا: كاروسيل بالعرض، بيتعبى من resources/js/pages/home.js --}}
<section class="trend">
    <div class="wrap">
        <x-section-head :title="$c['f']['title']" />
        <div class="rowx" id="trend" tabindex="0" aria-label="الدورات الأكثر طلبًا"></div>
        <div class="rnav rv">
            <button data-d="p" aria-label="السابق" style="transform:rotate(-90deg)"><x-icon name="chev" /></button>
            <button data-d="n" aria-label="التالي" style="transform:rotate(90deg)"><x-icon name="chev" /></button>
        </div>
        <x-announcement />
    </div>
</section>
