{{-- دعوة للتسجيل آخر الصفحة --}}
<section class="sec" style="padding-top:0">
    <div class="wrap">
        <div class="cta rv">
            <img class="wm" src="{{ asset('assets/img/mark-white.png') }}" alt="">
            <div style="position:relative"><h2>جاهز تبدأ رحلتك الطبية؟</h2><p>أنشئ حسابك خلال دقيقة، واختر دورتك الأولى.</p></div>
            <div class="b">
                <x-button variant="w" :href="route('register')" arrow>أنشئ حسابك</x-button>
                <x-button variant="g" :href="route('courses.index')">تصفّح الدورات</x-button>
            </div>
        </div>
    </div>
</section>
