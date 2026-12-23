{{-- نموذج الشهادة الموثّقة --}}
@props(['course' => __('الإنعاش القلبي الرئوي BLS'), 'courseId' => null])
<div {{ $attributes->class(['certi']) }}>
    <div class="lg"><img src="{{ asset('assets/img/mark-color.png') }}" alt=""><b>{{ config('academy.name') }}<br><span style="font-weight:500;color:#038d99">{{ config('academy.tagline') }}</span></b></div>
    <h5>CERTIFICATE</h5>
    <span class="s">{{ __('شهادة إتمام دورة تدريبية تُمنح إلى') }}</span>
    <span class="nm">{{ __('اسم المتدرّب') }}</span>
    <span class="cr" @if ($courseId) id="{{ $courseId }}" @endif>{{ $course }}</span>
    <div class="bt"><span class="s">{{ __('رقم الشهادة HTA-2026-0000') }}<br>{{ __('تحقق عبر مسح الرمز') }}</span><span class="qr" aria-label="{{ __('رمز تحقق (نموذج)') }}"></span></div>
</div>
