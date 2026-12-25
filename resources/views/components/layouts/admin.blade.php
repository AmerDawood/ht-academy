{{-- قالب لوحة الإدارة ولوحة المدرّب (role=trainer): قائمة جانبية + شريط علوي + الأقسام. ستايل وسكربت خاصين (resources/css/admin.css و resources/js/admin.js) --}}
@props(['title' => __('لوحة الإدارة'), 'boot' => [], 'role' => 'admin'])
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
    <script>window.HTA = { asset: @json(asset('assets')) }; window.ADMIN = @json($boot);</script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body data-role="{{ $role }}">
<x-icon-sprite />

<x-admin.sidebar :role="$role" />
<div class="scrim" id="scrim"></div>

<div class="main">
    <x-admin.topbar :role="$role" />

    {{ $slot }}
</div>
<x-admin.overlays />
</body>
</html>
