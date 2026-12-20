{{-- الدورات المتاحة: فلترة حسب التخصص (البطاقات من resources/js/components/course-card.js) --}}
<section class="sec" id="courses">
    <div class="wrap">
        <x-section-head :tag="$c['f']['tag']" :title="$c['f']['title']" :text="$c['f']['text']" />
        <div class="chips rv" id="home-chips" style="justify-content:center;margin-bottom:34px"></div>
        <div class="grid" id="home-grid"></div>
        @if ($c['f']['note'])<p class="sample">{{ $c['f']['note'] }}</p>@endif
        <div class="center"><x-button :href="route('courses.index')" arrow>{{ $c['f']['btn'] }}</x-button></div>
    </div>
</section>
