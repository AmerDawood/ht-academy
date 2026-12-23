{{-- قالب لوحة الطالب: قائمة جانبية + شريط علوي + الأقسام. ستايل وسكربت خاصين (resources/css/dashboard.css و resources/js/dashboard.js) --}}
@props(['title' => __('لوحة الطالب'), 'nav' => [], 'notes' => [], 'unread' => false, 'mode' => 'full'])
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ \App\Support\Lang::dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — {{ config('academy.name') }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('assets/img/mark-color.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php($routes = ['apply' => route('dashboard.apply'), 'support' => route('dashboard.support'), 'profile' => route('dashboard.profile'), 'password' => route('dashboard.password'), 'seen' => route('dashboard.seen'), 'setPassword' => route('dashboard.password.set'), 'cancel' => url('/dashboard/requests')])
    <script>window.HTA = { asset: {{ Js::from(asset('assets')) }}, routes: {{ Js::from($routes) }} };</script>
    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
</head>
<body data-mode="{{ $mode }}">
<x-icon-sprite />

<x-student.sidebar :nav="$nav" />
<div class="scrim" id="scrim"></div>

<div class="main">
    <x-student.topbar :notes="$notes" :unread="$unread" />
    @if (session('notice'))
        <p class="notice" role="status"><x-icon name="info" />{{ session('notice') }}</p>
    @endif

    {{-- رجوع واضح للرئيسية من أي صفحة داخل اللوحة (بيختفي بالرئيسية نفسها، resources/js/dashboard/app.js) --}}
    <nav class="vback-w" aria-label="{{ __('رجوع') }}"><a class="vback" id="vback" href="#overview" hidden><x-icon name="arrow-l" />{{ __('رجوع للرئيسية') }}</a></nav>

    {{ $slot }}
</div>
{{ $after ?? '' }}
@if (auth()->user()?->must_set_password)
    @include('sections.student.set-password')
@endif
</body>
</html>
