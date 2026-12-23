{{-- قائمة اختيار بسيطة. options: مصفوفة نصوص، أو [القيمة => النص الظاهر] · placeholder: خيار أول فاضي مثل «اختر دولتك» --}}
@props(['id', 'options' => [], 'placeholder' => null])
<select id="{{ $id }}" {{ $attributes }}>
    @if ($placeholder)
        <option value="" disabled selected>{{ $placeholder }}</option>
    @endif
    @foreach ($options as $value => $option)
        <option @if (is_string($value)) value="{{ $value }}" @endif>{{ $option }}</option>
    @endforeach
</select>
