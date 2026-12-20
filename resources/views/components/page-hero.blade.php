{{-- رأس الصفحات الداخلية: مسار التنقل + العنوان + الوصف، وصور مائلة على الجنب وموجة بالآخر. الـ slot لأي إضافات تحت الوصف --}}
@props(['title', 'text' => null, 'crumbs' => [], 'photos' => ['03', '10', '05', '07']])
<section class="ph-hero">
    <x-page-hero-art :photos="$photos" />
    <div class="wrap">
        <x-breadcrumbs :items="$crumbs" />
        <h1>{{ $title }}</h1>
        @if ($text)<p>{{ $text }}</p>@endif
        {{ $slot }}
    </div>
    <x-wave class="ph-wave" />
</section>
