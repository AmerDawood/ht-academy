{{-- من نحن: صورة + نبذة عن الأكاديمية (النص من الملف التعريفي) --}}
@php
    $facts = [
        ['steth', 'تدريب عملي', 'على المهارات السريرية الأساسية'],
        ['layers', 'حضوري وعن بُعد', 'ومدمج بمواعيد مرنة'],
        ['qr', 'شهادة موثّقة', 'برقم ورمز تحقق إلكتروني'],
        ['book', 'محتوى عربي', 'واضح ويصل لكل متدرّب'],
    ];
@endphp
<section class="sec about" id="about">
    <div class="wrap">
        <x-section-head tag="من نحن" title="مؤسسة تدريبية تصنع كوادر صحية جاهزة للميدان." />

        <div class="about-grid">
            <div class="about-media rv">
                <div class="about-photo"><img src="{{ asset('assets/img/about.webp') }}" alt="مدرّب بالزي الطبي" loading="lazy" width="720" height="865"></div>
                <div class="about-badge"><span class="i"><x-icon name="steth" /></span><span><b>مدرّبون من الميدان</b><small>تدريب عملي بإشراف مباشر</small></span></div>
            </div>

            <div class="about-text rv">
                <p class="lead">{{ config('academy.full_name') }} مؤسسة تدريبية مقرّها غزة، تُعِدّ الكوادر الصحية في التمريض والإسعافات الأولية والمجالات الطبية المساندة.</p>
                <p>نؤمن أن المهارة الطبية لا تُكتسب من الكتاب وحده، لذلك نبني برامجنا على توازن مدروس بين التعلّم النظري والتطبيق العملي، على يد مدرّبين يمارسون المهنة.</p>
                <p>هدفنا أن يخرج المتدرّب جاهزًا لسوق العمل الصحي: واثقًا بمهارته، ملتزمًا بأخلاقيات المهنة، وقادرًا على خدمة مجتمعه.</p>

                <div class="about-facts">
                    @foreach ($facts as [$icon, $title, $text])
                        <div><span class="i"><x-icon :name="$icon" /></span><span><b>{{ $title }}</b><small>{{ $text }}</small></span></div>
                    @endforeach
                </div>

                <div class="about-cta">
                    <x-button :href="route('courses.index')" arrow>تصفّح الدورات</x-button>
                    <x-button variant="o" :href="route('contact')">تواصل معنا</x-button>
                </div>
            </div>
        </div>
    </div>
</section>
