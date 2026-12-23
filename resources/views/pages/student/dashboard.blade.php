{{--
    لوحة الطالب. كل قسم بيظهر حسب الرابط: /dashboard#courses ، #tasks ...
    $d من App\Support\StudentData:
    - light: ما عنده دورة مقبولة لسا، لوحة خفيفة يختار منها دورة ويقدّم عليها ويتابع طلبه
    - full : عنده دورة مقبولة، اللوحة الكاملة ببياناته
--}}
@php
    $full = $d['mode'] === 'full';
    $pendingTasks = count($d['tasks']['upcoming']);
    $inReview = collect($d['receipts'])->where('state', 'review')->count();
    $nav = $full
        ? [[__('التعلّم'), [['overview', __('نظرة عامة'), 'home'], ['courses', __('دوراتي'), 'layers', count($d['courses'])], ['tasks', __('المهام والنتائج'), 'quiz', $pendingTasks ?: null], ['materials', __('المواد التعليمية'), 'book'], ['explore', __('تصفّح الدورات'), 'search']]],
           [__('حسابي'), [['certificates', __('الشهادات'), 'award'], ['payments', __('المدفوعات'), 'pay'], ['support', __('الدعم والتواصل'), 'chat'], ['settings', __('الإعدادات'), 'gear']]]]
        : [[__('ابدأ من هون'), [['overview', __('الرئيسية'), 'home'], ['explore', __('الدورات المتاحة'), 'layers', count($d['catalog'])]]],
           [__('حسابي'), [['payments', __('المدفوعات'), 'pay', $inReview ?: null], ['support', __('الدعم والتواصل'), 'chat'], ['settings', __('الإعدادات'), 'gear']]]];
    $sections = $full ? ['overview', 'courses', 'tasks', 'materials', 'explore', 'certificates', 'payments', 'support', 'settings'] : ['welcome', 'explore', 'payments', 'support', 'settings'];
@endphp
<x-layouts.dashboard :nav="$nav" :notes="$d['notes']" :unread="$d['unread']" :mode="$d['mode']">
    @foreach ($sections as $section)
        @include("sections.student.{$section}")
    @endforeach

    <x-slot:after>@include('sections.student.apply-modal')</x-slot:after>
</x-layouts.dashboard>
