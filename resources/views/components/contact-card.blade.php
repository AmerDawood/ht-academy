{{-- بطاقة وسيلة تواصل --}}
@props(['icon', 'label', 'value', 'ltr' => true])
<div class="ccard"><span class="i"><x-icon :name="$icon" /></span><div><small>{{ $label }}</small><b @if ($ltr) class="en" @endif>{{ $value }}</b></div></div>
