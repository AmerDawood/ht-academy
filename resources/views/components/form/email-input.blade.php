{{-- البريد الإلكتروني (اتجاه ltr) --}}
@props(['id'])
<input id="{{ $id }}" type="email" autocomplete="email" placeholder="name@example.com" dir="ltr" style="text-align:{{ \App\Support\Lang::isEn() ? 'left' : 'right' }}" {{ $attributes }}>
