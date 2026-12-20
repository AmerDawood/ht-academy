{{-- قائمة اختيار بسيطة. options: مصفوفة نصوص · placeholder: خيار أول فاضي مثل «اختر دولتك» --}}
@props(['id', 'options' => [], 'placeholder' => null])
<select id="{{ $id }}" {{ $attributes }}>
    @if ($placeholder)
        <option value="" disabled selected>{{ $placeholder }}</option>
    @endif
    @foreach ($options as $option)
        <option>{{ $option }}</option>
    @endforeach
</select>
