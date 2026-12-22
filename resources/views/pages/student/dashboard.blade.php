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
        ? [['التعلّم', [['overview', 'نظرة عامة', 'home'], ['courses', 'دوراتي', 'layers', count($d['courses'])], ['tasks', 'المهام والنتائج', 'quiz', $pendingTasks ?: null], ['materials', 'المواد التعليمية', 'book'], ['explore', 'تصفّح الدورات', 'search']]],
           ['حسابي', [['certificates', 'الشهادات', 'award'], ['payments', 'المدفوعات', 'pay'], ['support', 'الدعم والتواصل', 'chat'], ['settings', 'الإعدادات', 'gear']]]]
        : [['ابدأ من هون', [['overview', 'الرئيسية', 'home'], ['explore', 'الدورات المتاحة', 'layers', count($d['catalog'])]]],
           ['حسابي', [['payments', 'المدفوعات', 'pay', $inReview ?: null], ['support', 'الدعم والتواصل', 'chat'], ['settings', 'الإعدادات', 'gear']]]];
    $sections = $full ? ['overview', 'courses', 'tasks', 'materials', 'explore', 'certificates', 'payments', 'support', 'settings'] : ['welcome', 'explore', 'payments', 'support', 'settings'];
@endphp
<x-layouts.dashboard :nav="$nav" :notes="$d['notes']" :unread="$d['unread']" :mode="$d['mode']">
    @foreach ($sections as $section)
        @include("sections.student.{$section}")
    @endforeach

    <x-slot:after>@include('sections.student.apply-modal')</x-slot:after>
</x-layouts.dashboard>
