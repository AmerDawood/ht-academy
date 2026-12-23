{{-- قالب صفحات الدخول وإنشاء الحساب: شرائح على جنب والنموذج على الجنب الثاني --}}
@props([
    'title' => null,
    'page' => null,
    'heading',
    'subheading',
    'switchText',
    'switchLabel',
    'switchRoute',
])
<x-layouts.base :title="$title" :page="$page">
    <main>
        <div class="auth">
            <x-auth.showcase />
            <div class="frm">
                <div class="tp">
                    <a href="{{ route('home') }}" class="brand"><img src="{{ asset('assets/img/mark-color.png') }}" alt="" width="40"><span><b>{{ __('الرئيسية') }}</b></span></a>
                    <p>{{ $switchText }} <a href="{{ route($switchRoute) }}">{{ $switchLabel }}</a></p>
                    <x-lang-switch />
                </div>
                <div class="box">
                    <h1>{{ $heading }}</h1>
                    <p>{{ $subheading }}</p>
                    {{ $slot }}
                </div>
                <div class="foot">
                    <span>© <span data-year>{{ date('Y') }}</span> {{ config('academy.name') }}</span>
                    <span><a href="{{ route('privacy') }}">{{ __('سياسة الخصوصية') }}</a> · <a href="{{ route('terms') }}">{{ __('الشروط والأحكام') }}</a></span>
                </div>
            </div>
        </div>
        <x-site.floating-contact />
    </main>
</x-layouts.base>
