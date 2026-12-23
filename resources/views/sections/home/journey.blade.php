{{-- رحلة التعلّم: خطوات على خط زمني. العناوين والنصوص من «محتوى الموقع»، والشكل التوضيحي لكل خطوة ثابت حسب رقمها (k) --}}
@php($ordinals = [__('الخطوة الأولى'), __('الخطوة الثانية'), __('الخطوة الثالثة'), __('الخطوة الرابعة'), __('الخطوة الخامسة'), __('الخطوة السادسة'), __('الخطوة السابعة'), __('الخطوة الثامنة')])
<section class="sec" id="journey">
    <div class="wrap">
        <x-section-head :tag="$c['f']['tag']" :title="$c['f']['title']" :text="$c['f']['text']" />

        <div class="tl">
            <span class="fill"></span>

            @foreach ($c['l'] as $i => $step)
                <x-journey-step :step="$ordinals[$i] ?? __('الخطوة').' '.($i + 1)" :title="$step['t']" :text="$step['s'] ?? ''" :visual-style="($step['k'] ?? 0) == 5 ? 'position:relative' : null">
                    @switch($step['k'] ?? 0)
                    @case(1)
                <div class="mini">
                    <div class="r"><img class="th" src="{{ asset('assets/img/photos/10-s.webp') }}" alt=""><div><h4>{{ __('الإنعاش القلبي الرئوي BLS') }}</h4><small>{{ __('حضوري · 12 ساعة · الدفعة القادمة') }}</small></div></div>
                    <div class="okline"><x-icon name="check-c" /> {{ __('تم استلام طلب التسجيل') }}</div>
                </div>
                        @break
                    @case(2)
                <div class="mini">
                    <h4>{{ __('الوحدة الثانية: الإنعاش للبالغين') }}</h4>
                    <div class="bar" style="margin-top:10px"><i style="width:60%"></i></div>
                    <div class="lessons">
                        <div><x-icon name="check-c" /> {{ __('سلسلة البقاء') }}<span>{{ __('15 د') }}</span></div>
                        <div class="cur"><x-icon name="play" /> {{ __('ضغطات الصدر: العمق والمعدل') }}<span>{{ __('20 د') }}</span></div>
                        <div><x-icon name="play" /> {{ __('التنفس الإنقاذي') }}<span>{{ __('18 د') }}</span></div>
                    </div>
                </div>
                        @break
                    @case(3)
                <div class="ph"><img src="{{ asset('assets/img/photos/10-s.webp') }}" alt="{{ __('متدرّبون أثناء جلسة إنعاش قلبي على دمية تدريب') }}" loading="lazy"><span class="pill w"><x-icon name="flask" /> {{ __('جلسة عملية مع المدرّب') }}</span></div>
                        @break
                    @case(4)
                <div class="mini quiz">
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--muted)"><span>{{ __('اختبار · الإنعاش القلبي') }}</span><span class="en">3 / 5</span></div>
                    <div class="steps" style="margin-top:8px"><i class="d"></i><i class="d"></i><i class="d"></i><i></i><i></i></div>
                    <p class="q">{{ __('ما المعدل الموصى به لضغطات الصدر عند البالغين؟') }}</p>
                    <button class="o" data-ok="0">{{ __('60 إلى 80 ضغطة في الدقيقة') }}</button>
                    <button class="o" data-ok="1">{{ __('100 إلى 120 ضغطة في الدقيقة') }}</button>
                    <button class="o" data-ok="0">{{ __('140 إلى 160 ضغطة في الدقيقة') }}</button>
                    <p class="fb" aria-live="polite"></p>
                </div>
                        @break
                    @case(5)
                <x-certificate course-id="c-cert" /><span class="unlock">{{ __('جاهزة') }}</span>
                        @break
                    @endswitch
                </x-journey-step>
            @endforeach
        </div>

        <div class="center"><x-button :href="route('courses.index')" arrow>{{ __('اكتشف كل الدورات') }}</x-button></div>
    </div>
</section>
