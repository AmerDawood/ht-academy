{{-- لوحة الطالب (واجهة فقط). كل قسم بيظهر حسب الرابط: /dashboard#courses ، #schedule ... --}}
<x-layouts.dashboard>
    @foreach (['overview', 'courses', 'schedule', 'materials', 'exams', 'attendance', 'certificates', 'payments', 'support', 'settings'] as $section)
        @include("sections.student.{$section}")
    @endforeach
</x-layouts.dashboard>
