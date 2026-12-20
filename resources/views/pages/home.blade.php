{{-- الرئيسية: الأقسام وترتيبها وظهورها من «محتوى الموقع» بلوحة الإدارة (App\Support\SiteContent) --}}
<x-layouts.app page="home" header-over>
    @foreach (\App\Support\SiteContent::homeOrder() as $section)
        @include("sections.home.{$section}", ['c' => \App\Support\SiteContent::section($section)])
    @endforeach
</x-layouts.app>
