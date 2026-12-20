{{-- عنوان القسم: الوسم الصغير + العنوان + وصف. light للخلفيات الغامقة --}}
@props([
    'tag' => null,
    'title',
    'text' => null,
    'reveal' => true,
    'light' => false,
])
<div {{ $attributes->class(['head', 'rv' => $reveal]) }} @if ($light) style="color:#fff" @endif>
    @if ($tag)<span class="tag">{{ $tag }}</span>@endif
    <h2 @if ($light) style="color:#fff" @endif>{{ $title }}</h2>
    @if ($text)<p @if ($light) style="color:rgba(255,255,255,.9)" @endif>{{ $text }}</p>@endif
    {{ $slot }}
</div>
