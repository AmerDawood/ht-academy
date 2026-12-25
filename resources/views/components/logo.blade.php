{{--
    شعار الأكاديمية حسب لغة الصفحة (عربي بالعربي، إنجليزي بالإنجليزي).
    type: stack = الشكل الأساسي (الكف فوق الاسم، المستعمل بكل مكان)، c = الكلام فوق بعضه والكف جنبه، h = سطر واحد عريض
    tone: color = للخلفيات الفاتحة، white = للخلفيات الغامقة
    الملفات بـ public/assets/img/logo (مصدرها identity/logo-2026-12-25 بمجلد المشروع)
--}}
@props(['type' => 'stack', 'tone' => 'color', 'alt' => null])
@php
    $lang = \App\Support\Lang::isEn() ? 'en' : 'ar';
    $sizes = [
        'en' => ['c' => [1195, 396], 'h' => [1562, 362], 'stack' => [830, 622]],
        'ar' => ['c' => [1183, 379], 'h' => [2165, 364], 'stack' => [831, 611]],
    ];
    $type = isset($sizes[$lang][$type]) ? $type : 'stack';
    $file = 'logo-'.$lang.($type === 'stack' ? '' : '-'.$type).($tone === 'white' ? '-white' : '');
    $size = $sizes[$lang][$type];
@endphp
<img src="{{ asset('assets/img/logo/'.$file.'.svg').'?v=4' }}" alt="{{ $alt ?? __(config('academy.full_name')) }}" width="{{ $size[0] }}" height="{{ $size[1] }}" {{ $attributes->merge(['class' => 'logo-img']) }}>
