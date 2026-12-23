{{-- البيانات والروابط اللي بيقرأها الـ JavaScript (resources/js/core/data.js) --}}
<script>
    window.HTA = {
        asset: @json(asset('assets')),
        routes: {
            courses: @json(route('courses.index')),
            course: @json(route('courses.show', '__ID__')),
            enroll: @json(route('enroll', '__ID__')),
            enrollPost: @json(route('enroll.store')),
            contactPost: @json(route('contact.store')),
            login: @json(url('/login')),
            register: @json(url('/register')),
            dashboard: @json(route('dashboard')),
            learn: @json(route('learn', '__ID__')),
        },
        data: @json(\App\Support\Courses::forFrontend()),
        {{-- الطالب المسجّل دخوله (لتعبئة النماذج تلقائيًا) --}}
        me: @json(auth('web')->user()?->only(['name', 'email', 'phone'])),
        {{-- الدورات اللي قدّم عليها (بتظهر «تم التقديم» بدل زر التسجيل) --}}
        mine: @json((object) \App\Support\Courses::mine()),
    };
</script>
