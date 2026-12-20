{{-- تسجيل دخول الإدارة (resources/js/admin-login.js بيبعت POST لـ /admin/login) --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>دخول الإدارة — {{ config('academy.name') }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('assets/img/mark-color.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <script>window.HTA = { adminUrl: @json(route('admin')), loginUrl: @json(url('/admin/login')) };</script>
    @vite(['resources/css/admin.css', 'resources/js/admin-login.js'])
</head>
<body>
<x-icon-sprite />
{{-- تسجيل دخول الإدارة: النموذج على جنب ولوحة الهوية على الجنب الثاني --}}
<main class="alog">
  <section class="alog-f">
    <a class="alog-home" href="{{ route('home') }}"><x-icon name="arrow-ul" />الموقع</a>
    <div class="alog-box">
      <img class="alog-mark" src="{{ asset('assets') }}/img/mark-color.png" alt="" width="56" height="56">
      <h1>دخول الإدارة</h1>
      <p class="muted">للمشرفين فقط.</p>
      <form id="alf" novalidate>
        <label class="f" for="ale">البريد الإلكتروني
          <span class="alog-in"><x-icon name="mail" /><input id="ale" type="email" autocomplete="username" dir="ltr" placeholder="admin@htacademy.ps" required></span>
          <small class="alog-err" id="ale-e"></small>
        </label>
        <label class="f" for="alp"><span class="alog-row">كلمة السر<button type="button" class="lnk" id="alforgot">نسيت كلمة السر؟</button></span>
          <span class="alog-in"><x-icon name="lock" /><input id="alp" type="password" autocomplete="current-password" dir="ltr" required><button type="button" class="ia" id="aleye" aria-label="إظهار كلمة السر"><x-icon name="eye" /></button></span>
          <small class="alog-err" id="alp-e"></small>
        </label>
        <label class="alog-rem"><input type="checkbox" id="alrem"> تذكّرني على هذا الجهاز</label>
        <button class="btn b-p alog-go" type="submit"><x-icon name="shield" />تسجيل الدخول</button>
      </form>
      <p class="alog-note"><x-icon name="info" />نسخة تجريبية: الدخول ما بيتحقق من حساب فعلي لسا.</p>
    </div>
  </section>
  <aside class="alog-art" aria-hidden="true">
    <svg class="ecg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M0 70 H380 l18 -26 16 52 22 -92 20 116 16 -50 H700 l14 -18 14 30 14 -12 H1200"/></svg>
    <div class="alog-art-in">
      <img src="{{ asset('assets') }}/img/logo-horizontal-white.png" alt="" height="64">
      <h2>لوحة إدارة<br><mark>الأكاديمية</mark></h2>
      <ul>
        <li><x-icon name="layers" />الدورات ودروسها وملفاتها</li>
        <li><x-icon name="users" />الطلاب وطلبات التسجيل</li>
        <li><x-icon name="chart" />المدفوعات والتقارير</li>
      </ul>
    </div>
  </aside>
</main>
<div class="toast" id="toast" role="status"><x-icon name="check-c" /><span></span></div>
</body>
</html>
