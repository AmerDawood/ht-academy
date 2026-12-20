{{-- رسالة النجاح اللي بتظهر بدل النموذج بعد الإرسال --}}
@props(['title'])
<div {{ $attributes->class(['done']) }} role="status">
    <x-icon name="check-c" />
    <h3>{{ $title }}</h3>
    <p>{{ $slot }}</p>
    {{ $actions ?? '' }}
</div>
