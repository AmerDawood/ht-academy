{{-- رأس الصفحات الداخلية: مسار التنقل + العنوان + الوصف. الـ slot لأي إضافات تحت الوصف --}}
@props(['title', 'text' => null, 'crumbs' => []])
<section class="ph-hero">
    <div class="wrap">
        <x-breadcrumbs :items="$crumbs" />
        <h1>{{ $title }}</h1>
        @if ($text)<p>{{ $text }}</p>@endif
        {{ $slot }}
    </div>
</section>
