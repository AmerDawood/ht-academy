{{-- اللوحة الخفيفة: طالب ما عنده دورة مقبولة لسا --}}
@php
    $pending = collect($d['requests'])->firstWhere('status', 'pending');
    $picks = collect($d['catalog'])->whereNull('mine')->where('closed', false)->take(3);
@endphp
<section class="view" id="v-overview">
  <div class="g">
    <div class="card wel s12 start">
      <svg class="ecg" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 70 H380 l18 -26 16 52 22 -92 20 116 16 -50 H700 l14 -18 14 30 14 -12 H1200"/></svg>
      <div class="tx">
        <span class="tag">{{ $pending ? 'طلبك وصلنا' : 'حسابك جاهز' }}</span>
        <h2>أهلاً يا {{ $d['first'] }}،<br><mark>{{ $pending ? 'طلبك قيد المراجعة' : 'خلّينا نبدأ رحلتك' }}</mark></h2>
        @if ($pending)
          <p>وصل طلبك لدورة «{{ $pending['title'] }}». الإدارة بتراجعه، وأول ما ينقبل بتلاقي دروسك ومهامك وتقدّمك كلها هون.</p>
        @else
          <p>اختر الدورة اللي بتناسبك وقدّم طلبك بضغطة. بعد ما توافق الإدارة بتفتحلك دروس الدورة خطوة بخطوة.</p>
        @endif
        <div class="acts">
          <a class="btn b-m" href="#explore"><x-icon name="layers" />{{ $pending ? 'تصفّح دورات ثانية' : 'اختر دورتك' }}</a>
          <a class="btn b-g" href="#support"><x-icon name="chat" />عندك سؤال؟</a>
        </div>
      </div>
      <ol class="journey" aria-label="خطوات البداية">
        <li class="ok"><b>أنشأت حسابك</b><small>تمام، هاي أول خطوة</small></li>
        <li class="{{ $pending ? 'ok' : 'on' }}"><b>اختر دورة وقدّم طلبك</b><small>من الدورات المتاحة</small></li>
        <li class="{{ $pending ? 'on' : '' }}"><b>الإدارة بتراجع طلبك</b><small>وبتتواصل معك بخصوص الرسوم</small></li>
        <li><b>ابدأ التعلّم</b><small>دروس ومهام وشهادة موثّقة</small></li>
      </ol>
    </div>
  </div>

  @include('sections.student.partials.requests')

  @if ($picks->isNotEmpty())
    <div class="ch" style="margin:26px 2px 14px"><h3><x-icon name="star" />{{ $pending ? 'دورات ممكن تعجبك كمان' : 'دورات مقترحة لك' }}</h3><a class="lnk" href="#explore">كل الدورات<x-icon name="arrow-l" style="width:16px" /></a></div>
    <div class="cg">
      @foreach ($picks as $i => $c)
        @include('sections.student.partials.catalog-card', ['c' => $c, 'i' => $i])
      @endforeach
    </div>
  @endif
</section>
