{{--
    صفحة الدورة للطالب المسجّل: أقسام وخطوات بالترتيب اللي حطّه الأدمن (دروس، ملفات، اختبارات، مهام).
    كل خطوة بتنفتح بـ #l12 أو #t3، والطالب بيعلّم الدروس كمكتملة وبيسلّم المهام من هون.
--}}
@php
    use App\Support\Learning;
    $total = count($keys);
    $steps = collect($outline)->flatMap(fn ($s) => collect($s['steps'])->map(fn ($st) => $st + ['section' => $s['title']]));
@endphp
<x-layouts.learn :title="$course->title">
<div class="lr" id="lr" data-start="{{ $start }}" data-done='@json($done)' data-total="{{ $total }}"
     data-step-url="{{ url('/dashboard/courses/'.$course->slug.'/steps') }}" data-task-url="{{ url('/dashboard/courses/'.$course->slug.'/tasks') }}">
  <header class="lh">
    <a class="back" href="{{ route('dashboard') }}#courses"><x-icon name="arrow-l" /><span>لوحتي</span></a>
    <img class="mk" src="{{ asset('assets/img/mark-white.png') }}" alt="">
    <div class="lt"><small>{{ $course->category?->name ?? 'دورة' }}@if ($course->trainer) · {{ $course->trainer->name }}@endif</small><h1>{{ $course->title }}</h1></div>
    <div class="lp" title="تقدّمك بالدورة">
      <div class="ring sm" data-p="{{ $percent }}" id="pRing"><svg viewBox="0 0 140 140"><circle class="tr" cx="70" cy="70" r="60"/><circle class="vl" cx="70" cy="70" r="60"/></svg><div><b class="en" id="pPct">{{ $percent }}%</b></div></div>
      <span><b class="en" id="pDone">{{ count($done) }}</b> من <b class="en">{{ $total }}</b> خطوة</span>
    </div>
    <button class="ibtn cbtn" id="currBtn" aria-label="محتوى الدورة" aria-controls="curr"><x-icon name="layers" /></button>
  </header>

  <div class="lw">
    <main class="stage" id="stage">
      @if (! $total)
        <div class="card ept"><x-icon name="book" /><h2>المحتوى قيد التجهيز</h2><p class="muted">الإدارة لسا بتضيف دروس هالدورة. أول ما تنزل بتلاقيها هون بالترتيب.</p><a class="btn b-p" href="{{ route('dashboard') }}">رجوع للوحتي</a></div>
      @endif

      @foreach ($steps as $i => $st)
        @include('sections.learn.step', ['st' => $st, 'n' => $i + 1])
      @endforeach

      @if ($total)
        <nav class="snav" aria-label="التنقل بين الخطوات">
          <button class="btn b-o" id="prev" type="button"><x-icon name="arrow-l" class="flip" />السابق</button>
          <span class="pos" id="sPos"></span>
          <button class="btn b-p" id="doneBtn" type="button"><x-icon name="check" /><span>علّمها مكتملة وكمّل</span></button>
          <button class="btn b-o" id="next" type="button">التالي<x-icon name="arrow-l" /></button>
        </nav>
      @endif

      <section class="about card">
        <div class="tabs" role="tablist">
          <button role="tab" aria-selected="true" data-tab="tOver">عن الدورة</button>
          <button role="tab" aria-selected="false" data-tab="tFiles">ملفات الدورة <span class="en">{{ $course->files->count() }}</span></button>
        </div>
        <div id="tOver" class="tab">
          @if ($course->description)<p class="txt">{!! nl2br(e($course->description)) !!}</p>@endif
          <div class="meta" style="margin-top:12px">
            <span><x-icon name="layers" /><span class="en">{{ count($outline) }}</span> أقسام</span>
            <span><x-icon name="book" /><span class="en">{{ $total }}</span> خطوة</span>
            @if ($course->hours)<span><x-icon name="clock" /><span class="en">{{ $course->hours }}</span> ساعة</span>@endif
            <span><x-icon name="map-pin" />{{ $course->mode }}</span>
            <span><x-icon name="signal" />{{ $course->level }}</span>
          </div>
          @if ($course->trainer)
            <div class="li" style="margin-top:12px"><span class="av">{{ \App\Support\AdminData::initials($course->trainer->name) }}</span><div class="bd"><p>{{ $course->trainer->name }}</p><small>{{ $course->trainer->title }}</small></div></div>
          @endif
        </div>
        <div id="tFiles" class="tab" hidden>
          <div class="lst">
            @forelse ($course->files as $f)
              <div class="li"><span class="ico ext">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::limit($f->ext, 4, '')) }}</span><div class="bd"><p>{{ $f->name }}</p><small class="en">{{ \App\Support\AdminData::size($f->size) }}</small></div><a class="btn b-o b-s" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($f->path) }}" target="_blank" rel="noopener" download><x-icon name="download" />تحميل</a></div>
            @empty
              <p class="empty">ما في ملفات عامة لهالدورة. مرفقات كل درس موجودة داخل الدرس نفسه.</p>
            @endforelse
          </div>
        </div>
      </section>
    </main>

    <aside class="curr" id="curr" aria-label="محتوى الدورة">
      <div class="ch"><h3><x-icon name="layers" />محتوى الدورة</h3><button class="ibtn cx" id="currX" aria-label="إغلاق"><x-icon name="x" /></button></div>
      @foreach ($outline as $si => $s)
        @php $sKeys = array_column($s['steps'], 'key'); @endphp
        <details class="sec" open data-keys='@json($sKeys)'>
          <summary><span><b>{{ $s['id'] ? 'القسم '.($si + 1).': ' : '' }}{{ $s['title'] }}</b><small><span class="en sd">{{ count(array_intersect($sKeys, $done)) }}</span> / <span class="en">{{ count($sKeys) }}</span></small></span><x-icon name="chev" class="cv" /></summary>
          <ol>
            @forelse ($s['steps'] as $st)
              @php [$ic, $tn] = Learning::TYPES[$st['type']]; $isDone = in_array($st['key'], $done, true); @endphp
              <li class="it {{ $isDone ? 'ok' : '' }}" data-key="{{ $st['key'] }}">
                @if ($st['kind'] === 'lesson')
                  <button class="ck" type="button" data-toggle="{{ $st['key'] }}" aria-pressed="{{ $isDone ? 'true' : 'false' }}" aria-label="مكتملة: {{ $st['title'] }}"><x-icon name="check" /></button>
                @else
                  <span class="ck" title="بتكتمل لما تسلّم المهمة"><x-icon name="check" /></span>
                @endif
                <a href="#{{ $st['key'] }}"><span class="tt">{{ $st['title'] }}</span><small><x-icon :name="$ic" />{{ $tn }}@if ($st['duration']) · {{ $st['duration'] }}@endif</small></a>
              </li>
            @empty
              <li class="none">ما في خطوات بهالقسم لسا</li>
            @endforelse
          </ol>
        </details>
      @endforeach
    </aside>
  </div>
  <div class="scrim" id="cScrim"></div>
</div>
</x-layouts.learn>
