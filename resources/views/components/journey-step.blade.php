{{-- خطوة في «رحلة التعلّم». الـ slot هو الشكل التوضيحي على الجنب --}}
@props(['step', 'title', 'text', 'visualStyle' => null])
<div class="st rv">
    <div class="tx"><small>{{ $step }}</small><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
    <span class="nd"></span>
    <div class="vis" @if ($visualStyle) style="{{ $visualStyle }}" @endif>{{ $slot }}</div>
</div>
