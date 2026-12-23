{{-- الجنب البصري لصفحات الدخول وإنشاء الحساب: شعار + عنوان + شرائح --}}
<div class="vis">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('assets/img/mark-white.png') }}" alt="" width="44"><span><b style="color:#fff">{{ config('academy.name') }}</b><small style="color:var(--mint)">{{ config('academy.tagline') }}</small></span></a>
    <h2>{{ __('تعلّم المهارة.') }}<br><span>{{ __('مارسها بثقة.') }}</span></h2>

    <div class="slides">
        <div class="track">
            <div class="sl">
                <div class="app" style="min-height:0;grid-template-columns:1fr">
                    <div class="main">
                        <x-dashboard.stats :items="[['68%', __('إنجاز الدورة')], ['94%', __('الحضور')], ['17/20', __('آخر اختبار')]]" />
                        <x-dashboard.next-session :title="__('جلسة عملية: الإنعاش القلبي')" :meta="__('10:00 ص · مختبر المهارات')" />
                    </div>
                </div>
                <b>{{ __('تابع تقدّمك من لوحتك') }}</b>
            </div>
            <div class="sl">
                <div class="ph"><img src="{{ asset('assets/img/photos/10-s.webp') }}" alt=""></div>
                <b>{{ __('تدرّب عمليًا بإشراف مباشر') }}</b>
            </div>
            <div class="sl">
                <div><x-certificate course-id="c-cert" /></div>
                <b>{{ __('شهادة موثّقة برمز QR') }}</b>
            </div>
        </div>
        <div class="dots">
            <button aria-label="{{ __('الشريحة 1') }}" aria-current="true"></button>
            <button aria-label="{{ __('الشريحة 2') }}"></button>
            <button aria-label="{{ __('الشريحة 3') }}"></button>
        </div>
    </div>
</div>
