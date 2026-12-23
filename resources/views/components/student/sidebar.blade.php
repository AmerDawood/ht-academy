{{-- القائمة الجانبية للوحة الطالب. nav: [[عنوان المجموعة, [[id, الاسم, الأيقونة, العدد], ...]], ...] --}}
@props(['nav' => []])
<aside class="sb" id="sb" aria-label="{{ __('القائمة الجانبية') }}">
  <button class="x" id="sbx" aria-label="{{ __('إغلاق القائمة') }}"><x-icon name="x" /></button>
  <a class="logo" href="{{ route('dashboard') }}#overview"><img src="{{ asset('assets/img/logo-horizontal-white.png') }}" alt="{{ __('أكاديمية حسن الطهراوي للتدريب والتأهيل الطبي') }}"></a>
  @foreach ($nav as [$group, $items])
    <h6>{{ $group }}</h6>
    <nav>
      @foreach ($items as $item)
        <a href="{{ route('dashboard') }}#{{ $item[0] }}" data-v="{{ $item[0] }}" data-title="{{ $item[1] }}"><x-icon :name="$item[2]" /><span>{{ $item[1] }}</span>@if (! empty($item[3]))<span class="cnt en">{{ $item[3] }}</span>@endif</a>
      @endforeach
    </nav>
  @endforeach
  <div class="help">
    <b>{{ __('تحتاج مساعدة؟') }}</b>
    <p>{{ __('فريق الأكاديمية ومدرّبك جاهزين يردّوا على أسئلتك.') }}</p>
    <a class="btn b-m b-s" href="{{ route('dashboard') }}#support"><x-icon name="chat" />{{ __('تواصل معنا') }}</a>
  </div>
  <div class="me">
    @php $student = auth()->user(); @endphp
    <span class="av">{{ \App\Support\AdminData::initials($student?->name ?? '') }}</span>
    <span><b>{{ $student?->name }}</b><small class="en" style="direction:ltr">{{ $student?->email }}</small></span>
    <form method="post" action="{{ route('logout') }}" style="margin-inline-start:auto">@csrf<button type="submit" aria-label="{{ __('تسجيل الخروج') }}" title="{{ __('تسجيل الخروج') }}"><x-icon name="logout" /></button></form>
  </div>
</aside>
