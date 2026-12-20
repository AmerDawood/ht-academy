{{-- لوحة الإدارة (واجهة فقط). كل قسم بيظهر حسب الرابط: /admin#courses ، #content ، #course-bls ... --}}
<x-layouts.admin>
    @foreach (['overview', 'courses', 'course', 'categories', 'content', 'trainers', 'students', 'requests', 'certificates', 'payments', 'reports', 'messages', 'settings'] as $section)
        @include("sections.admin.{$section}")
    @endforeach
</x-layouts.admin>
