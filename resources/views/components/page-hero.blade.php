{{-- رأس الصفحات الداخلية: مسار التنقل + العنوان + الوصف، بشكل بسيط على خلفية الصفحة (بدون بانر أو صور). الـ slot لأي إضافات تحت الوصف --}}
@props(['title', 'text' => null, 'crumbs' => [], 'photos' => []])
<section class="ph-hero ph-plain">
    <div class="wrap">
        <x-breadcrumbs :items="$crumbs" />
        <h1>{{ $title }}</h1>
        @if ($text)<p>{{ $text }}</p>@endif
        {{ $slot }}
    </div>
</section>
