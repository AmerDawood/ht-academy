{{--
    حقل نموذج: العنوان + الصندوق + مكان رسالة الخطأ.
    for: id الحقل · label: العنوان · icon: أيقونة داخل الصندوق
    error: يضيف <div class="err" id="{for}-e"> اللي بيعبيه الـ JavaScript
    labelAside (slot اختياري): رابط جنب العنوان مثل «نسيت كلمة السر؟»
    after (slot اختياري): محتوى تحت الصندوق
--}}
@props([
    'for',
    'label',
    'icon' => null,
    'error' => true,
])
<div {{ $attributes }}>
    @isset($labelAside)
        <div class="lbl"><label for="{{ $for }}">{{ $label }}</label>{{ $labelAside }}</div>
    @else
        <label class="lbl" for="{{ $for }}">{{ $label }}</label>
    @endisset
    <div class="field">@if ($icon)<x-icon :name="$icon" />@endif{{ $slot }}</div>
    {{ $after ?? '' }}
    @if ($error)<div class="err" id="{{ $for }}-e"></div>@endif
</div>
