{{--
    شعار الأكاديمية حسب لغة الصفحة (عربي بالعربي، إنجليزي بالإنجليزي).
    type: h = أفقي (للهيدر والقوائم)، stack = الشكل الأساسي (الكف فوق الاسم)
    tone: color = للخلفيات الفاتحة، white = للخلفيات الغامقة
    الملفات بـ public/assets/img/logo (مصدرها identity/logo-2026-12-25 بمجلد المشروع)
--}}
@props(['type' => 'h', 'tone' => 'color', 'alt' => null])
@php
    $lang = \App\Support\Lang::isEn() ? 'en' : 'ar';
    $file = 'logo-'.$lang.($type === 'h' ? '-h' : '').($tone === 'white' ? '-white' : '');
    $size = $type === 'h' ? ($lang === 'en' ? [1562, 362] : [2165, 364]) : ($lang === 'en' ? [830, 622] : [826, 611]);
@endphp
<img src="{{ asset('assets/img/logo/'.$file.'.svg') }}" alt="{{ $alt ?? __(config('academy.full_name')) }}" width="{{ $size[0] }}" height="{{ $size[1] }}" {{ $attributes->merge(['class' => 'logo-img']) }}>
