{{-- شهادة الطالب الصادرة: صفحة للعرض والطباعة (Ctrl+P أو زر الطباعة) --}}
@php $c = $certificate; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ \App\Support\Lang::dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ __('شهادة') }} {{ $c->student_name }} — {{ config('academy.name') }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('assets/img/mark-color.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page{size:A4 landscape;margin:0}
        *{box-sizing:border-box}
        body{margin:0;background:#eef4f7;font-family:"Poppins","Cairo",system-ui,sans-serif;color:#0b2a38;display:grid;place-items:center;min-height:100vh;padding:24px}
        .bar{position:fixed;top:16px;inset-inline:0;display:flex;justify-content:center;gap:10px}
        .bar a,.bar button{font:600 14px inherit;font-family:inherit;border:0;border-radius:99px;padding:10px 18px;cursor:pointer;background:#013348;color:#fff;text-decoration:none}
        .bar a{background:#fff;color:#013348;border:1.5px solid #e1edf0}
        .cert{width:min(1000px,100%);aspect-ratio:1.414;background:#fff;border-radius:18px;position:relative;overflow:hidden;padding:6% 7%;display:flex;flex-direction:column;box-shadow:0 30px 60px -30px rgba(1,51,72,.45)}
        .cert::before{content:"";position:absolute;inset-block:0;inset-inline-end:0;width:3.4%;background:linear-gradient(180deg,#03a9b2,#013348)}
        .cert::after{content:"";position:absolute;width:46%;aspect-ratio:1;border-radius:50%;border:44px solid rgba(166,230,215,.18);inset-inline-start:-16%;bottom:-30%}
        .lg{display:flex;align-items:center;gap:14px}
        .lg img{width:70px}
        .lg b{font-size:18px;line-height:1.4;color:#013348}.lg span{display:block;font-weight:500;color:#038d99;font-size:14px}
        h1{font:800 clamp(26px,4vw,44px) Poppins,sans-serif;letter-spacing:.14em;color:#013348;margin:5% 0 0}
        .s{color:#5a7280;font-size:clamp(14px,1.6vw,18px);margin-top:8px}
        .nm{font-size:clamp(28px,4.4vw,50px);font-weight:700;color:#013348;margin:3% 0 1%;border-bottom:2px solid #a6e6d7;align-self:flex-start;padding-bottom:6px}
        .cr{font-size:clamp(18px,2.4vw,26px);font-weight:600;color:#038d99}
        .ft{margin-top:auto;display:flex;justify-content:space-between;align-items:flex-end;gap:20px;position:relative;z-index:1}
        .ft small{display:block;color:#5a7280;font-size:13px}.ft b{font-family:Poppins,sans-serif;color:#013348;direction:ltr;unicode-bidi:isolate}
        .sg{border-top:1.5px solid #cfdfe6;padding-top:6px;min-width:200px;text-align:center;color:#5a7280;font-size:13px}
        @media print{body{background:#fff;padding:0}.bar{display:none}.cert{width:100%;height:100vh;border-radius:0;box-shadow:none;aspect-ratio:auto}}
    </style>
</head>
<body>
<div class="bar"><button type="button" onclick="window.print()">{{ __('طباعة أو حفظ PDF') }}</button><a href="{{ route('dashboard') }}#certificates">{{ __('رجوع للوحتي') }}</a></div>
<main class="cert">
    <div class="lg"><img src="{{ asset('assets/img/mark-color.png') }}" alt=""><b>{{ config('academy.name') }}<span>{{ config('academy.tagline') }}</span></b></div>
    <h1>CERTIFICATE</h1>
    <span class="s">{{ __('شهادة إتمام دورة تدريبية تُمنح إلى') }}</span>
    <span class="nm">{{ $c->student_name }}</span>
    <span class="s">{{ __('لإتمامه بنجاح متطلبات دورة') }}</span>
    <span class="cr">{{ $c->course?->title }}</span>
    <div class="ft">
        <div><small>{{ __('رقم الشهادة') }}</small><b>{{ $c->number }}</b><small style="margin-top:6px">{{ __('تاريخ الإصدار:') }} {{ \App\Support\AdminData::date($c->issued_at) }}</small></div>
        <div class="sg">{{ __('إدارة الأكاديمية') }}</div>
    </div>
</main>
</body>
</html>
