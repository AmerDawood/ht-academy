{{-- الأسئلة الشائعة: الأسئلة نفسها في config/courses.php (faq) --}}
<section class="sec" id="faq">
    <div class="wrap faq">
        <x-section-head tag="الأسئلة الشائعة" title="عندك سؤال؟" text="إذا ما لقيت جوابك هون، تواصل معنا ومنرد عليك بأسرع وقت." :reveal="false">
            <x-button variant="o" :href="route('contact')" style="margin-top:20px">تواصل معنا</x-button>
        </x-section-head>
        <div id="faq-list"></div>
    </div>
</section>
