{{-- شريط تنبيه: دورة التسجيل فيها مفتوح (من «محتوى الموقع» → شريط الإعلان) --}}
@php
    $ann = \App\Support\SiteContent::section('ann');
    $course = $ann['on'] ? \App\Support\Courses::find($ann['f']['course'] ?? '') : null;
@endphp
@if ($course && empty($course['closed']))
    <a class="announce rv" href="{{ route('enroll', $course['id']) }}">
        <span class="announce-tx">
            @if ($ann['f']['deadline'])<span class="announce-pill"><x-icon name="clock" /> {{ $ann['f']['deadline'] }}</span>@endif
            <b>{{ $ann['f']['title'] }}</b>
            <small>{{ str_replace(':course', $course['t'], $ann['f']['text']) }}</small>
        </span>
        <span class="announce-go" aria-hidden="true"><x-icon name="arrow-l" /></span>
    </a>
@endif
