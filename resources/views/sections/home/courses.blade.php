{{-- الدورات المتاحة: فلترة حسب التخصص (البطاقات من resources/js/components/course-card.js) --}}
<section class="sec" id="courses">
    <div class="wrap">
        <x-section-head tag="الدورات المتاحة" title="اختر دورتك وابدأ التدريب." text="برامج قصيرة ومكثفة بمنهج واضح وتدريب عملي، تؤهلك لسوق العمل الصحي." />
        <div class="chips rv" id="home-chips" style="justify-content:center;margin-bottom:34px"></div>
        <div class="grid" id="home-grid"></div>
        <p class="sample">الدورات والأسعار والمدد المعروضة بيانات تجريبية للعرض.</p>
        <div class="center"><x-button :href="route('courses.index')" arrow>عرض كل الدورات</x-button></div>
    </div>
</section>
