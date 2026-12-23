{{-- اللوحة الخفيفة: طالب ما عنده دورة مقبولة لسا --}}
@php
    $pending = collect($d['requests'])->firstWhere('status', 'pending');
    $picks = collect($d['catalog'])->whereNull('mine')->where('closed', false)->take(3);
@endphp
<section class="view" id="v-overview">
  <div class="g">
    <div class="card wel s12 start">
      <div class="tx">
        <span class="tag">{{ $pending ? __('طلبك وصلنا') : __('حسابك جاهز') }}</span>
        <h2>{{ $pending ? __('طلبك قيد المراجعة يا').' '.$d['first'] : __('أهلاً يا').' '.$d['first'].__('، خلّينا نبدأ') }}</h2>
        @if ($pending)
          <p>{{ __('وصل طلبك لدورة «') }}{{ $pending['title'] }}{{ __('». الإدارة بتراجعه، وأول ما ينقبل بتلاقي دروسك ومهامك وتقدّمك كلها هون.') }}</p>
        @else
          <p>{{ __('اختر الدورة اللي بتناسبك وقدّم طلبك بضغطة. بعد ما توافق الإدارة بتفتحلك دروس الدورة خطوة بخطوة.') }}</p>
        @endif
        <div class="acts">
          <a class="btn b-p" href="#explore"><x-icon name="layers" />{{ $pending ? __('تصفّح دورات ثانية') : __('اختر دورتك') }}</a>
          @if ($pending)<a class="lnk" href="#payments">{{ __('وين وصل إشعار الدفع؟') }}<x-icon name="arrow-l" style="width:16px" /></a>@endif
          <a class="lnk" href="#support">{{ __('عندك سؤال؟') }}<x-icon name="arrow-l" style="width:16px" /></a>
        </div>
      </div>
      <ol class="journey" aria-label="{{ __('خطوات البداية') }}">
        <li class="ok"><b>{{ __('أنشأت حسابك') }}</b><small>{{ __('تمام، هاي أول خطوة') }}</small></li>
        <li class="{{ $pending ? 'ok' : 'on' }}"><b>{{ __('اختر دورة وقدّم طلبك') }}</b><small>{{ __('وارفع إشعار دفع الرسوم') }}</small></li>
        <li class="{{ $pending ? 'on' : '' }}"><b>{{ __('الإدارة بتراجع طلبك') }}</b><small>{{ __('بتراجع طلبك وإشعار الدفع') }}</small></li>
        <li><b>{{ __('ابدأ التعلّم') }}</b><small>{{ __('دروس ومهام وشهادة موثّقة') }}</small></li>
      </ol>
    </div>
  </div>

  @if ($picks->isNotEmpty())
    <div class="ch" style="margin:26px 2px 14px"><h3><x-icon name="star" />{{ $pending ? __('دورات ممكن تعجبك كمان') : __('دورات مقترحة لك') }}</h3><a class="lnk" href="#explore">{{ __('كل الدورات') }}<x-icon name="arrow-l" style="width:16px" /></a></div>
    <div class="cg">
      @foreach ($picks as $i => $c)
        @include('sections.student.partials.catalog-card', ['c' => $c, 'i' => $i])
      @endforeach
    </div>
  @endif
</section>
