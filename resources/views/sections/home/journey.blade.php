{{-- رحلة التعلّم: خطوات على خط زمني. العناوين والنصوص من «محتوى الموقع»، والشكل التوضيحي لكل خطوة ثابت حسب رقمها (k) --}}
@php($ordinals = ['الخطوة الأولى', 'الخطوة الثانية', 'الخطوة الثالثة', 'الخطوة الرابعة', 'الخطوة الخامسة', 'الخطوة السادسة', 'الخطوة السابعة', 'الخطوة الثامنة'])
<section class="sec" id="journey">
    <div class="wrap">
        <x-section-head :tag="$c['f']['tag']" :title="$c['f']['title']" :text="$c['f']['text']" />

        <div class="tl">
            <span class="fill"></span>

            @foreach ($c['l'] as $i => $step)
                <x-journey-step :step="$ordinals[$i] ?? 'الخطوة '.($i + 1)" :title="$step['t']" :text="$step['s'] ?? ''" :visual-style="($step['k'] ?? 0) == 5 ? 'position:relative' : null">
                    @switch($step['k'] ?? 0)
                    @case(1)
                <div class="mini">
                    <div class="r"><img class="th" src="{{ asset('assets/img/photos/10-s.webp') }}" alt=""><div><h4>الإنعاش القلبي الرئوي BLS</h4><small>حضوري · 12 ساعة · الدفعة القادمة</small></div></div>
                    <div class="okline"><x-icon name="check-c" /> تم استلام طلب التسجيل</div>
                </div>
                        @break
                    @case(2)
                <div class="mini">
                    <h4>الوحدة الثانية: الإنعاش للبالغين</h4>
                    <div class="bar" style="margin-top:10px"><i style="width:60%"></i></div>
                    <div class="lessons">
                        <div><x-icon name="check-c" /> سلسلة البقاء<span>15 د</span></div>
                        <div class="cur"><x-icon name="play" /> ضغطات الصدر: العمق والمعدل<span>20 د</span></div>
                        <div><x-icon name="play" /> التنفس الإنقاذي<span>18 د</span></div>
                    </div>
                </div>
                        @break
                    @case(3)
                <div class="ph"><img src="{{ asset('assets/img/photos/10-s.webp') }}" alt="متدرّبون أثناء جلسة إنعاش قلبي على دمية تدريب" loading="lazy"><span class="pill w"><x-icon name="flask" /> جلسة عملية مع المدرّب</span></div>
                        @break
                    @case(4)
                <div class="mini quiz">
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--muted)"><span>اختبار · الإنعاش القلبي</span><span class="en">3 / 5</span></div>
                    <div class="steps" style="margin-top:8px"><i class="d"></i><i class="d"></i><i class="d"></i><i></i><i></i></div>
                    <p class="q">ما المعدل الموصى به لضغطات الصدر عند البالغين؟</p>
                    <button class="o" data-ok="0">60 إلى 80 ضغطة في الدقيقة</button>
                    <button class="o" data-ok="1">100 إلى 120 ضغطة في الدقيقة</button>
                    <button class="o" data-ok="0">140 إلى 160 ضغطة في الدقيقة</button>
                    <p class="fb" aria-live="polite"></p>
                </div>
                        @break
                    @case(5)
                <x-certificate course-id="c-cert" /><span class="unlock">جاهزة</span>
                        @break
                    @endswitch
                </x-journey-step>
            @endforeach
        </div>

        <div class="center"><x-button :href="route('courses.index')" arrow>اكتشف كل الدورات</x-button></div>
    </div>
</section>
