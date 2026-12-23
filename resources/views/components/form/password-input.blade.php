{{-- كلمة السر مع زر الإظهار/الإخفاء --}}
@props(['id', 'autocomplete' => 'current-password', 'placeholder' => '••••••••'])
<input id="{{ $id }}" type="password" autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}" {{ $attributes }}>
<button type="button" class="eye" data-for="{{ $id }}" aria-label="{{ __('إظهار كلمة السر') }}"><x-icon name="eye" /></button>
