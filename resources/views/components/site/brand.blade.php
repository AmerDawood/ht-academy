{{-- شعار الأكاديمية بالهيدر (نسخة ملونة ونسخة بيضاء فوق الهيرو) --}}
<a class="brand" href="{{ route('home') }}" aria-label="{{ config('academy.name') }}{{ __('، الرئيسية') }}">
    <img class="c" src="{{ asset('assets/img/mark-color.png') }}" alt="" width="44" height="48">
    <img class="w" src="{{ asset('assets/img/mark-white.png') }}" alt="" width="44" height="48">
    <span><b>{{ config('academy.name') }}</b><small>{{ config('academy.tagline') }}</small></span>
</a>
