{{-- رحلة التعلّم: خمس خطوات على خط زمني بيتعبى مع التمرير --}}
<section class="sec" id="journey">
    <div class="wrap">
        <x-section-head tag="رحلة التعلّم" title="من التسجيل حتى الشهادة." text="خمس خطوات واضحة، وكل خطوة بتتابعها من لوحتك." />

        <div class="tl">
            <span class="fill"></span>

            <x-journey-step step="الخطوة الأولى" title="اختر دورتك وسجّل" text="تصفّح الدورات حسب التخصص والنمط، واختر الدفعة والموعد اللي بناسبك.">
                <div class="mini">
                    <div class="r"><img class="th" src="{{ asset('assets/img/photos/10-s.webp') }}" alt=""><div><h4>الإنعاش القلبي الرئوي BLS</h4><small>حضوري · 12 ساعة · الدفعة القادمة</small></div></div>
                    <div class="okline"><x-icon name="check-c" /> تم استلام طلب التسجيل</div>
                </div>
            </x-journey-step>

            <x-journey-step step="الخطوة الثانية" title="تعلّم الأساس النظري" text="محاضرات قصيرة ومنظمة، حضورية أو أونلاين، مع مواد ومراجع متاحة دائمًا في لوحتك.">
                <div class="mini">
                    <h4>الوحدة الثانية: الإنعاش للبالغين</h4>
                    <div class="bar" style="margin-top:10px"><i style="width:60%"></i></div>
                    <div class="lessons">
                        <div><x-icon name="check-c" /> سلسلة البقاء<span>15 د</span></div>
                        <div class="cur"><x-icon name="play" /> ضغطات الصدر: العمق والمعدل<span>20 د</span></div>
                        <div><x-icon name="play" /> التنفس الإنقاذي<span>18 د</span></div>
                    </div>
                </div>
            </x-journey-step>

            <x-journey-step step="الخطوة الثالثة" title="طبّق في مختبر المهارات" text="تدريب عملي على دمى ومحاكيات وأدوات حقيقية، بمجموعات صغيرة وإشراف مباشر.">
                <div class="ph"><img src="{{ asset('assets/img/photos/10-s.webp') }}" alt="متدرّبون أثناء جلسة إنعاش قلبي على دمية تدريب" loading="lazy"><span class="pill w"><x-icon name="flask" /> جلسة عملية مع المدرّب</span></div>
            </x-journey-step>

            <x-journey-step step="الخطوة الرابعة" title="اجتز التقييم" text="اختبار نظري قصير وتقييم عملي للمهارة، والنتيجة بتظهر مباشرة في لوحتك. جرّب السؤال.">
                <div class="mini quiz">
                    <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--muted)"><span>اختبار · الإنعاش القلبي</span><span class="en">3 / 5</span></div>
                    <div class="steps" style="margin-top:8px"><i class="d"></i><i class="d"></i><i class="d"></i><i></i><i></i></div>
                    <p class="q">ما المعدل الموصى به لضغطات الصدر عند البالغين؟</p>
                    <button class="o" data-ok="0">60 إلى 80 ضغطة في الدقيقة</button>
                    <button class="o" data-ok="1">100 إلى 120 ضغطة في الدقيقة</button>
                    <button class="o" data-ok="0">140 إلى 160 ضغطة في الدقيقة</button>
                    <p class="fb" aria-live="polite"></p>
                </div>
            </x-journey-step>

            <x-journey-step step="الخطوة الخامسة" title="استلم شهادتك الموثّقة" text="شهادة باسمك برقم ورمز QR، يتحقق منها صاحب العمل إلكترونيًا، وبتضل محفوظة في حسابك." visual-style="position:relative">
                <x-certificate course-id="c-cert" /><span class="unlock">جاهزة</span>
            </x-journey-step>
        </div>

        <div class="center"><x-button :href="route('courses.index')" arrow>اكتشف كل الدورات</x-button></div>
    </div>
</section>
