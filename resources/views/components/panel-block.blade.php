{{-- قسم بعنوان داخل صفحة الدورة --}}
@props(['title' => null, 'panel' => true])
<div class="blk">
    @if ($title)<h2>{{ $title }}{{ $titleAside ?? '' }}</h2>@endif
    @if ($panel)
        <div {{ $attributes->class(['panel']) }}>{{ $slot }}</div>
    @else
        {{ $slot }}
    @endif
</div>
