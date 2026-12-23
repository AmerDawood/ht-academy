{{--
    الهيكل الأساسي لكل الصفحات: <head> والأيقونات والسكربتات.
    html باتجاه ltr عشان شريط التمرير يضل على اليمين، واتجاه المحتوى من <body>: rtl بالعربي و ltr بالإنجليزي.
--}}
@props([
    'title' => null,
    'page' => null,
    'description' => config('academy.description'),
    'course' => null,
])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' | '.config('academy.name') : config('academy.full_name') }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="icon" href="{{ asset('assets/img/mark-color.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.frontend-data')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body dir="{{ \App\Support\Lang::dir() }}" data-page="{{ $page }}" @if ($course) data-course="{{ $course }}" @endif>
<x-icon-sprite />
{{ $slot }}
@stack('scripts')
</body>
</html>
