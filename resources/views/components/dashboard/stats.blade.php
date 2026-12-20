{{-- أرقام لوحة الطالب. items: [[الرقم, الوصف], ...] --}}
@props(['items' => []])
<div class="k">
    @foreach ($items as [$value, $label])
        <div><b>{{ $value }}</b><small>{{ $label }}</small></div>
    @endforeach
</div>
