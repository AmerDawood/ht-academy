{{-- رقم الجوال: علم الدولة ورمزها من مكتبة intl-tel-input (resources/js/components/phone.js) --}}
@props([
    'id',
    'country' => 'ps',
    'placeholder' => '59 000 0000',
])
<input id="{{ $id }}" type="tel" inputmode="tel" autocomplete="tel" placeholder="{{ $placeholder }}" dir="ltr" data-intl data-country="{{ $country }}" {{ $attributes }}>
