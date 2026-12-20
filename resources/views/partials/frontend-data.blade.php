{{-- البيانات والروابط اللي بيقرأها الـ JavaScript (resources/js/core/data.js) --}}
<script>
    window.HTA = {
        asset: @json(asset('assets')),
        routes: {
            courses: @json(route('courses.index')),
            course: @json(route('courses.show', '__ID__')),
            enroll: @json(route('enroll', '__ID__')),
        },
        data: @json(\App\Support\Courses::forFrontend()),
    };
</script>
