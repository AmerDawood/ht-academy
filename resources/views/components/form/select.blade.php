{{-- قائمة اختيار بسيطة. options: مصفوفة نصوص --}}
@props(['id', 'options' => []])
<select id="{{ $id }}" {{ $attributes }}>
    @foreach ($options as $option)
        <option>{{ $option }}</option>
    @endforeach
</select>
