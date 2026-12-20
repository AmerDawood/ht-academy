{{--
    زر/رابط بستايل الأكاديمية.
    variant: p (أساسي) · o (إطار) · w (أبيض) · g (شفاف) · a (مميز)
    arrow: يضيف دائرة السهم ↖ · icon: أيقونة بعد النص · block: بعرض كامل
    بدون href بيطلع <button> (type افتراضي button).
--}}
@props([
    'href' => null,
    'variant' => 'p',
    'arrow' => false,
    'icon' => null,
    'block' => false,
    'type' => 'button',
])
@php
    $classes = ['btn', 'btn-'.$variant, 'btn-block' => $block];
@endphp
@if ($href)
<a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}@if ($arrow) <span class="dot"><x-icon name="arrow-ul" /></span>@endif @if ($icon)<x-icon :name="$icon" />@endif</a>
@else
<button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}@if ($arrow) <span class="dot"><x-icon name="arrow-ul" /></span>@endif @if ($icon)<x-icon :name="$icon" />@endif</button>
@endif
