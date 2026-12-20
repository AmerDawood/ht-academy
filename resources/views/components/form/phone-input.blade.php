{{-- رقم الجوال مع اختيار رمز الدولة --}}
@props([
    'id',
    'codeId' => null,
    'codes' => ['+970', '+972', '+20', '+962'],
    'placeholder' => '59 000 0000',
])
<input id="{{ $id }}" type="tel" inputmode="tel" autocomplete="tel-national" placeholder="{{ $placeholder }}" dir="ltr" style="text-align:right" {{ $attributes }}>
<label class="sr" for="{{ $codeId ?? $id.'-cc' }}">رمز الدولة</label>
<select class="cc-sel" id="{{ $codeId ?? $id.'-cc' }}">
    @foreach ($codes as $code)
        <option>{{ $code }}</option>
    @endforeach
</select>
