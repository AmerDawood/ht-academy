{{-- اختيار الجنس: زرين جنب بعض (ذكر / أنثى). name و id أول خيار --}}
@props(['id', 'name' => 'gender'])
<div {{ $attributes }}>
    <span class="lbl" id="{{ $id }}-l">{{ __('الجنس') }}</span>
    <div class="gsel" role="radiogroup" aria-labelledby="{{ $id }}-l">
        <label><input type="radio" id="{{ $id }}" name="{{ $name }}" value="male"><span>{{ __('ذكر') }}</span></label>
        <label><input type="radio" name="{{ $name }}" value="female"><span>{{ __('أنثى') }}</span></label>
    </div>
    <div class="err" id="{{ $id }}-e"></div>
</div>
