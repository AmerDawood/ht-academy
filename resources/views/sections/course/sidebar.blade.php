{{-- البطاقة الجانبية: الصورة والسعر وزر التسجيل --}}
@php
    $includes = [
        ['play', __('محاضرات نظرية منظمة')],
        ['flask', __('جلسات تدريب عملي')],
        ['quiz', __('اختبارات وتقييم عملي')],
        ['award', __('شهادة برمز تحقق QR')],
        ['grid', __('متابعة كاملة من لوحة الطالب')],
    ];
@endphp
<aside class="cd-side">
    <div class="im">
        <img id="c-img" alt="">
        <button class="play" aria-label="{{ __('شاهد الفيديو التعريفي') }}"><x-icon name="play-f" /></button>
    </div>
    <div class="bd">
        <div class="price" id="c-price"></div>
        <x-button :href="route('enroll', $course['id'])" id="c-enroll" block icon="arrow-l" style="margin-top:16px;min-height:54px;font-size:17px">{{ __('سجّل في الدورة') }}</x-button>
        <x-button variant="o" :href="route('contact')" block style="margin-top:10px">{{ __('استفسر عن الدورة') }}</x-button>
        <ul class="inc">
            @foreach ($includes as [$icon, $label])
                <li><x-icon :name="$icon" /> {{ $label }}</li>
            @endforeach
        </ul>
        <p class="hint">{{ __('السعر والمواعيد بيانات تجريبية.') }}</p>
    </div>
</aside>
