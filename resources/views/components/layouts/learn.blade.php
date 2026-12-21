{{-- قالب صفحة الدورة للطالب (زي Udemy): شريط علوي + محتوى الخطوة + قائمة الأقسام. resources/css/learn.css و resources/js/learn.js --}}
@props(['title' => 'الدورة'])
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — {{ config('academy.name') }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('assets/img/mark-color.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/learn.css', 'resources/js/learn.js'])
</head>
<body class="learn">
<x-icon-sprite />
{{ $slot }}
<div class="toast" id="toast" role="status"><x-icon name="check-c" /><span></span></div>
</body>
</html>
