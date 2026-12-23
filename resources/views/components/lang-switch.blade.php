{{-- زر اللغة: بيبدّل بين العربي والإنجليزي وبيرجع لنفس الصفحة (route lang). short: «EN» بدل «English» (للهيدر) --}}
@props(['short' => false])
@php([$code, $name] = \App\Support\Lang::other())
<a {{ $attributes->class(['lang-sw']) }} href="{{ route('lang', $code) }}" hreflang="{{ $code }}" lang="{{ $code }}" title="{{ $code === 'en' ? 'English' : 'العربية' }}"><x-icon name="globe" /><span>{{ $short && $code === 'en' ? 'EN' : $name }}</span></a>
