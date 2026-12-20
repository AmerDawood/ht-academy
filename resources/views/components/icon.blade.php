{{-- أيقونة من ملف الأيقونات (components/icon-sprite.blade.php) --}}
@props(['name'])
<svg {{ $attributes->class(['ic']) }} aria-hidden="true"><use href="#i-{{ $name }}"/></svg>
