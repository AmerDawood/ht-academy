{{-- لوحة الطالب: المزايا + نموذج تفاعلي للوحة (تبويبات) --}}
@php
    $features = [
        ['chart', 'متابعة التقدّم', 'نسبة الإنجاز في كل دورة ووحدة'],
        ['calendar', 'الجدول والمواعيد', 'المحاضرات والجلسات العملية والتذكيرات'],
        ['book', 'المواد التعليمية', 'فيديوهات وملفات ومراجع لكل درس'],
        ['quiz', 'الاختبارات والنتائج', 'اختبارات قصيرة وتقييم عملي ودرجات'],
        ['check-c', 'سجل الحضور', 'حضورك في النظري والعملي أولاً بأول'],
        ['award', 'الشهادات الموثّقة', 'تحميل الشهادة ومشاركة رابط التحقق'],
        ['pay', 'المدفوعات', 'الرسوم والدفعات والفواتير'],
        ['chat', 'الدعم والتواصل', 'اسأل مدرّبك أو فريق الأكاديمية'],
    ];
    $tabs = [['home', 'الرئيسية', 'نظرة عامة'], ['sch', 'الجدول', 'الجدول'], ['cert', 'الشهادات', 'الشهادات']];
    $week = [
        ['السبت', 'محاضرة: سلسلة البقاء', 'أونلاين', false],
        ['الاثنين', 'جلسة عملية: الإنعاش للبالغين', 'حضوري', false],
        ['الثلاثاء', 'اختبار قصير: الوحدة الثانية', 'اختبار', true],
        ['الخميس', 'مراجعة مع المدرّب', 'أونلاين', false],
    ];
@endphp
<section class="sec soft" id="dashboard">
    <div class="wrap">
        <x-section-head tag="لوحة الطالب" title="كل تدريبك في مكان واحد." text="من أول يوم تسجيل لآخر يوم تستلم فيه شهادتك، كل اشي بتلاقيه بلوحتك." />

        <div class="dash rv">
            <svg class="ecg" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 70 H380 l18 -26 16 52 22 -92 20 116 16 -50 H700 l14 -18 14 30 14 -12 H1200"/></svg>
            <div>
                <h2>تابع تقدّمك<br><mark>خطوة بخطوة</mark></h2>
                <p>لوحة شخصية لكل طالب: جدولك، دروسك، حضورك، نتائجك، وشهاداتك، مع تواصل مباشر مع المدرّب.</p>
                <div class="svc">
                    @foreach ($features as [$icon, $title, $text])
                        <div><x-icon :name="$icon" /><span><b>{{ $title }}</b><small>{{ $text }}</small></span></div>
                    @endforeach
                </div>
                <x-button variant="w" :href="route('login')" arrow>ادخل لوحتك</x-button>
            </div>

            <div class="app" aria-label="نموذج للوحة الطالب">
                <div class="side" role="tablist" aria-label="أقسام اللوحة">
                    <img src="{{ asset('assets/img/mark-white.png') }}" alt="">
                    @foreach ($tabs as $i => [$key, $label])
                        <button role="tab" data-tab="{{ $key }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-label="{{ $label }}"><x-icon :name="['home' => 'home', 'sch' => 'calendar', 'cert' => 'award'][$key]" /></button>
                    @endforeach
                </div>
                <div class="main">
                    <div class="top">
                        <div><b>أهلاً، اسم الطالب</b><small>الدفعة التجريبية · غزة</small></div>
                        <div style="display:flex;gap:8px;align-items:center"><x-icon name="bell" /><span class="av">س</span></div>
                    </div>
                    <div class="tabs" role="tablist">
                        @foreach ($tabs as $i => [$key, , $label])
                            <button data-tab="{{ $key }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $label }}</button>
                        @endforeach
                    </div>

                    <div class="pane on" id="p-home">
                        <x-dashboard.stats :items="[['68%', 'إنجاز الدورة'], ['94%', 'نسبة الحضور'], ['17/20', 'آخر اختبار']]" />
                        <div class="box">
                            <h4>دوراتي <small>2 نشطة</small></h4>
                            <div class="pr">
                                <div><span><b>الإنعاش القلبي الرئوي BLS</b>68%</span><div class="bar"><i style="width:68%"></i></div></div>
                                <div><span><b>مكافحة العدوى والتعقيم</b>35%</span><div class="bar"><i style="width:35%"></i></div></div>
                            </div>
                        </div>
                        <x-dashboard.next-session title="جلسة عملية: ضغطات الصدر و AED" meta="10:00 ص · مختبر المهارات · المدرّب المسؤول" />
                    </div>

                    <div class="pane" id="p-sch">
                        <div class="box">
                            <h4>هذا الأسبوع <small>4 مواعيد</small></h4>
                            <div class="sch">
                                @foreach ($week as [$day, $what, $type, $isQuiz])
                                    <div><b>{{ $day }}</b><span>{{ $what }}</span><em @if ($isQuiz) class="p" @endif>{{ $type }}</em></div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="pane" id="p-cert">
                        <div class="box"><h4>شهاداتي</h4><div class="cert"><span class="c"></span><div><b style="font-size:14px">الإسعافات الأولية الأساسية</b><br><small class="ok">صادرة ومتاحة للتحقق</small></div></div></div>
                        <div class="box"><div class="cert"><span class="c" style="opacity:.4"></span><div><b style="font-size:14px">الإنعاش القلبي الرئوي BLS</b><br><small style="color:#5a7280">تُفتح بعد اجتياز التقييم العملي</small></div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
