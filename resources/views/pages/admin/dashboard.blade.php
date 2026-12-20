{{-- لوحة الإدارة: البيانات من App\Support\AdminData (window.ADMIN) والتعديلات عبر /admin/api. كل قسم بيظهر حسب الرابط: /admin#courses ، #content ، #course-bls ... --}}
<x-layouts.admin :boot="$boot">
    @foreach (['overview', 'courses', 'course', 'categories', 'content', 'trainers', 'students', 'requests', 'certificates', 'payments', 'reports', 'messages', 'settings'] as $section)
        @include("sections.admin.{$section}")
    @endforeach
</x-layouts.admin>
