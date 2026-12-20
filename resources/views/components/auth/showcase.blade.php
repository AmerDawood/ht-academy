{{-- الجنب البصري لصفحات الدخول وإنشاء الحساب: شعار + عنوان + شرائح --}}
<div class="vis">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('assets/img/mark-white.png') }}" alt="" width="44"><span><b style="color:#fff">{{ config('academy.name') }}</b><small style="color:var(--mint)">{{ config('academy.tagline') }}</small></span></a>
    <h2>تعلّم المهارة.<br><span>مارسها بثقة.</span></h2>
    <p>دورات طبية بتدريب عملي في مختبر المهارات، وشهادة باسمك قابلة للتحقق إلكترونيًا.</p>

    <div class="slides">
        <div class="track">
            <div class="sl">
                <div class="app" style="min-height:0;grid-template-columns:1fr">
                    <div class="main">
                        <x-dashboard.stats :items="[['68%', 'إنجاز الدورة'], ['94%', 'الحضور'], ['17/20', 'آخر اختبار']]" />
                        <x-dashboard.next-session title="جلسة عملية: الإنعاش القلبي" meta="10:00 ص · مختبر المهارات" />
                    </div>
                </div>
                <b>تابع تقدّمك من لوحتك</b>
            </div>
            <div class="sl">
                <div class="ph"><img src="{{ asset('assets/img/photos/10-s.webp') }}" alt=""></div>
                <b>تدرّب عمليًا بإشراف مباشر</b>
            </div>
            <div class="sl">
                <div><x-certificate course-id="c-cert" /></div>
                <b>شهادة موثّقة برمز QR</b>
            </div>
        </div>
        <div class="dots">
            <button aria-label="الشريحة 1" aria-current="true"></button>
            <button aria-label="الشريحة 2"></button>
            <button aria-label="الشريحة 3"></button>
        </div>
    </div>
</div>
