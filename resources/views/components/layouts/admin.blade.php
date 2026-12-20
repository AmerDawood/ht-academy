{{-- قالب لوحة الإدارة: قائمة جانبية + شريط علوي + الأقسام. ستايل وسكربت خاصين (resources/css/admin.css و resources/js/admin.js) --}}
@props(['title' => 'لوحة الإدارة'])
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $title }} — {{ config('academy.name') }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('assets/img/mark-color.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <script>window.HTA = { asset: @json(asset('assets')) };</script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
<x-icon-sprite />

<x-admin.sidebar />
<div class="scrim" id="scrim"></div>

<div class="main">
    <x-admin.topbar />
    <p class="demo"><x-icon name="info" />نموذج للعرض: الأسماء والأرقام كلها تجريبية، والتغييرات ما بتنحفظ.</p>

    {{ $slot }}
</div>
<x-admin.overlays />
<div class="toast" id="toast" role="status"><x-icon name="check-c" /><span></span></div>
</body>
</html>
