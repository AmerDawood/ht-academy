{{-- شريط تنبيه: دورة التسجيل فيها بيسكّر قريبًا (الإعدادات في config/academy.php → announcement) --}}
@php
    $cfg = config('academy.announcement');
    $course = $cfg ? \App\Support\Courses::find($cfg['course']) : null;
@endphp
@if ($course)
    <a class="announce rv" href="{{ route('enroll', $course['id']) }}">
        <span class="announce-tx">
            <span class="announce-pill"><x-icon name="clock" /> {{ $cfg['deadline'] }}</span>
            <b>{{ $cfg['title'] }}</b>
            <small>احجز مقعدك في دورة «{{ $course['t'] }}» قبل ما تكتمل الدفعة.</small>
        </span>
        <span class="announce-go" aria-hidden="true"><x-icon name="arrow-l" /></span>
    </a>
@endif
