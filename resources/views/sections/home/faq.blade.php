{{-- الأسئلة الشائعة: الأسئلة من «محتوى الموقع» (بتنمرر للـ JavaScript مع بيانات الدورات) --}}
<section class="sec" id="faq">
    <div class="wrap faq">
        <x-section-head :tag="$c['f']['tag']" :title="$c['f']['title']" :text="$c['f']['text']">
            <x-button variant="o" :href="route('contact')" style="margin-top:20px">{{ __('تواصل معنا') }}</x-button>
        </x-section-head>
        <div id="faq-list"></div>
    </div>
</section>
