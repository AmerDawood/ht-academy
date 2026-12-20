{{-- قالب الصفحات العادية: هيدر + المحتوى + زر التواصل العائم + فوتر --}}
@props([
    'title' => null,
    'page' => null,
    'description' => config('academy.description'),
    'course' => null,
    'headerOver' => false,   // الهيدر شفاف فوق الهيرو (الرئيسية)
    'fab' => true,           // زر «تواصل معنا» العائم
])
<x-layouts.base :title="$title" :page="$page" :description="$description" :course="$course">
    <x-site.header :over="$headerOver" />
    <main>
        {{ $slot }}
        @if ($fab)
            <x-site.floating-contact />
        @endif
    </main>
    <x-site.footer />
</x-layouts.base>
