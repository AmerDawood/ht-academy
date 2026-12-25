{{-- لوحة المدرّب: نفس قالب وسكربت لوحة الإدارة بوضع المدرّب (window.ADMIN.role = trainer، البيانات من App\Support\TrainerData).
     الأقسام: نظرة عامة، دوراتي، إدارة الدورة (#course-...)، طلابي، التصحيح. التعديلات عبر /trainer/api --}}
<x-layouts.admin :boot="$boot" role="trainer" :title="__('لوحة المدرّب')">
    @include('sections.trainer.overview')
    @include('sections.trainer.courses')
    @include('sections.admin.course', ['role' => 'trainer'])
    @include('sections.trainer.students')
    @include('sections.trainer.grading')
</x-layouts.admin>
