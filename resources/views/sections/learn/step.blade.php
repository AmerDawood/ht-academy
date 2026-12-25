{{-- خطوة وحدة بصفحة الدورة: درس (فيديو، درس مكتوب، جلسة، اختبار، ملف) أو مهمة. $st من Learning::outline --}}
@php
    use App\Support\Learning;
    use App\Support\AdminData;
    use Illuminate\Support\Facades\Storage;
    $m = $st['model'];
    [$ic, $tn] = Learning::TYPES[$st['type']]; $tn = __($tn);
@endphp
<article class="step" id="s-{{ $st['key'] }}" data-key="{{ $st['key'] }}" data-kind="{{ $st['kind'] }}" hidden>
  @if ($st['kind'] === 'lesson')
    @php
        $type = $st['type'];
        $url = $m->video_url;
        $att = $m->attachment ? app(\App\Support\Media\LessonMedia::class)->url($m->attachment) : null;
        // الفيديو: رابط يوتيوب/فيميو، رابط ملف فيديو، أو ملف فيديو مرفوع
        $embed = $type === 'video' ? Learning::embedUrl($url) : null;
        $direct = $type === 'video' ? (Learning::isDirectVideo($url) ? $url : ($att && Learning::isDirectVideo($m->attachment) ? $att : null)) : null;
        $player = $embed || $direct;
        $attIsPlayer = $direct && $direct === $att;
        $btn = match ($type) {
            'live' => $url ? ['users', __('ادخل الجلسة'), $url] : null,
            'quiz' => $url ? ['quiz', __('ابدأ الاختبار'), $url] : null,
            'video' => $url && ! $player ? ['play', __('افتح الفيديو'), $url] : null,
            'file' => $att ? ['download', __('حمّل الملف'), $att] : null,
            default => null,
        };
    @endphp
    @if ($embed)
      <div class="media"><iframe data-src="{{ $embed }}" title="{{ \App\Support\Lang::t($m->title) }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
    @elseif ($direct)
      <div class="media"><video controls preload="none" data-src="{{ $direct }}"></video></div>
    @else
      <div class="banner t-{{ $type }}"><span class="bi"><x-icon :name="$ic" /></span><div><small>{{ __('الخطوة') }} {{ $n }} · {{ $st['section'] }}</small><b>{{ $tn }}@if ($m->duration) · {{ $m->duration }}@endif</b></div>
        @if ($btn)
          <a class="btn b-m" href="{{ $btn[2] }}" target="_blank" rel="noopener" @if ($type === 'file') download @endif><x-icon :name="$btn[0]" />{{ $btn[1] }}</a>
        @endif
      </div>
    @endif
    <div class="sbody">
      @if ($player)<div class="sh"><span class="pill"><x-icon :name="$ic" />{{ $tn }}</span><small class="muted">{{ __('الخطوة') }} {{ $n }} · {{ $st['section'] }}@if ($m->duration) · {{ $m->duration }}@endif</small></div>@endif
      <h2>{{ \App\Support\Lang::t($m->title) }}</h2>
      @if ($type === 'live' && ($m->starts_at || $m->location))
        <div class="meta">
          @if ($m->starts_at)<span><x-icon name="calendar" />{{ $m->starts_at->locale('ar')->translatedFormat('l j F') }}</span><span><x-icon name="clock" /><span class="en">{{ $m->starts_at->format('g:i') }}</span> {{ $m->starts_at->format('A') === 'AM' ? __('صباحًا') : __('مساءً') }}</span>@endif
          @if ($m->location)<span><x-icon name="map-pin" />{{ $m->location }}</span>@endif
          @if ($url)<span><x-icon name="users" />{{ __('أونلاين') }}</span>@endif
        </div>
      @endif
      @if ($m->description)<div class="txt">{!! nl2br(e(\App\Support\Lang::t($m->description))) !!}</div>@endif
      @if ($att && ! $attIsPlayer && $type !== 'file')
        <a class="att" href="{{ $att }}" target="_blank" rel="noopener" download><span class="ico ext">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::limit(pathinfo($m->attachment, PATHINFO_EXTENSION) ?: 'file', 4, '')) }}</span><span><b>{{ __('مرفق الخطوة') }}</b><small>{{ basename($m->attachment) }}</small></span><x-icon name="download" /></a>
      @endif
      @if (! $m->description && ! $att && ! $url && ! $m->starts_at && ! $m->location)
        <p class="muted">{{ __('المدرّب ما أضاف تفاصيل لهالخطوة. علّمها مكتملة لما تخلّصها بالقاعة أو مع مدرّبك.') }}</p>
      @endif
      @foreach ($course->tasks->where('lesson_id', $m->id) as $lt)
        <a class="ltask" href="#t{{ $lt->id }}"><span class="ico"><x-icon :name="\App\Models\CourseTask::KINDS[$lt->kind()][1]" /></span><span><small>{{ $lt->isQuiz() ? __('اختبار هالدرس') : __('مهمة هالدرس') }}</small><b>{{ \App\Support\Lang::t($lt->title) }}</b></span><x-icon name="arrow-l" /></a>
      @endforeach
    </div>
  @else
    @php
        $sub = $subs->get($m->id);
        $sent = $sub && $sub->submitted_at;
        $kind = $m->kind();
        [$kLabel, $kIcon] = \App\Models\CourseTask::KINDS[$kind]; $kLabel = __($kLabel);
        $att = $m->attachment ? Storage::disk('public')->url($m->attachment) : null;
        $closed = ! $m->allow_late && $m->due_date && $m->due_date->endOfDay()->isPast();
        $canSubmit = $enrollment->status === 'active' && ! $sub?->isGraded() && (! $closed || $sent || $sub?->started_at);
        $qs = $kind === 'quiz' ? $m->questions : collect();
    @endphp
    <div class="banner t-task"><span class="bi"><x-icon :name="$kIcon" /></span><div><small>{{ __('الخطوة') }} {{ $n }} · {{ $st['section'] }}</small><b>{{ $kind === 'quiz' ? __('اختبار') : __('مهمة:').' '.$kLabel }}</b></div>
      @if ($sub?->isGraded())<span class="grade"><b class="en">{{ $sub->grade }}/{{ $m->max_grade }}</b><small>{{ __('علامتك') }}</small></span>@elseif ($sent)<span class="pill ok">{{ $kind === 'quiz' ? __('سلّمت الاختبار') : __('سلّمت') }}</span>@elseif ($closed && ! $sub?->started_at)<span class="pill bd">{{ __('انتهى الموعد') }}</span>@else<span class="pill wr">{{ $kind === 'quiz' ? __('بانتظارك') : __('بانتظار تسليمك') }}</span>@endif
    </div>
    <div class="sbody">
      <h2>{{ \App\Support\Lang::t($m->title) }}</h2>
      <div class="meta"><span><x-icon name="calendar" />{{ $kind === 'quiz' ? __('متاح لحد') : __('التسليم') }}: {{ $m->due_date ? AdminData::date($m->due_date) : __('بدون موعد') }}</span><span><x-icon name="award" />{{ __('العلامة من') }} <span class="en">{{ $m->max_grade }}</span></span>
        @if ($kind === 'quiz')<span><x-icon name="quiz" /><span class="en">{{ $qs->count() }}</span> {{ $qs->count() > 2 && $qs->count() < 11 ? __('أسئلة') : __('سؤال') }}</span>@if ($m->time_limit)<span><x-icon name="clock" />{{ __('الوقت') }} <span class="en">{{ $m->time_limit }}</span> {{ __('دقيقة') }}</span>@endif
        @else<span><x-icon :name="$kIcon" />{{ $kLabel }}</span>@endif
        @if ($m->allow_late && $kind !== 'quiz')<span><x-icon name="clock" />{{ __('التسليم المتأخر مسموح') }}</span>@endif</div>
      @if ($m->lesson)<p class="muted" style="font-size:13.5px">{{ __('تابعة لدرس «') }}{{ $m->lesson->title }}»</p>@endif
      @if ($m->instructions)<div class="txt">{!! nl2br(e(\App\Support\Lang::t($m->instructions))) !!}</div>@endif
      @if ($att)
        <a class="att" href="{{ $att }}" target="_blank" rel="noopener" download><span class="ico ext">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::limit(pathinfo($m->attachment, PATHINFO_EXTENSION) ?: 'file', 4, '')) }}</span><span><b>{{ __('ملف المهمة من المدرّب') }}</b><small>{{ basename($m->attachment) }}</small></span><x-icon name="download" /></a>
      @endif

      @if ($kind === 'quiz')
        @if ($sent)
          @php $review = \App\Support\Quiz::review($m, $sub); @endphp
          <div class="subm {{ $sub->isGraded() ? 'graded' : '' }}">
            <div class="ch"><h3><x-icon name="check-c" />{{ __('نتيجتك') }}</h3><small class="muted">{{ AdminData::date($sub->submitted_at) }}</small></div>
            @if ($sub->isGraded())
              <div class="fbk"><b>{{ __('علامتك:') }} <span class="en">{{ $sub->grade }}</span> {{ __('من') }} <span class="en">{{ $m->max_grade }}</span></b>@if ($sub->feedback)<p>{!! nl2br(e($sub->feedback)) !!}</p>@endif</div>
            @else
              <p class="muted" style="font-size:13.5px">{{ __('علامة الأسئلة التلقائية') }} <b class="en" style="color:var(--head)">{{ (int) $sub->auto_score }}</b>{{ __('، والمدرّب بيصحّح الإجابات المكتوبة وبتنزل علامتك النهائية.') }}</p>
            @endif
          </div>
          @if ($m->show_answers)
            <ol class="qrev">
              @foreach ($review as $q)
                <li class="{{ $q['ok'] === true ? 'ok' : ($q['ok'] === false ? 'no' : 'wait') }}">
                  <p class="qt">{{ $q['text'] }} <small class="en">({{ $q['points'] }})</small></p>
                  <p><span class="muted">{{ __('إجابتك:') }}</span> {{ $q['given'] !== '' ? $q['given'] : __('بدون إجابة') }}</p>
                  @if ($q['ok'] === false && $q['right'] !== '')<p><span class="muted">{{ __('الصح:') }}</span> {{ $q['right'] }}</p>@endif
                  @if ($q['ok'] === null)<p class="muted" style="font-size:13px">{{ __('بتنصحح من المدرّب') }}</p>@endif
                </li>
              @endforeach
            </ol>
          @endif
        @elseif ($canSubmit && $sub?->started_at)
          @php $deadline = $m->time_limit ? $sub->started_at->copy()->addMinutes($m->time_limit) : null; @endphp
          <form class="qform" data-task="{{ $m->id }}" @if ($deadline) data-deadline="{{ $deadline->toIso8601String() }}" @endif novalidate>
            @if ($deadline)<div class="qtimer" aria-live="polite"><x-icon name="clock" /><span>{{ __('الوقت المتبقي') }}</span><b class="en" data-left>--:--</b></div>@endif
            @foreach ($qs as $qi => $q)
              <fieldset class="q" data-q="{{ $q->id }}" data-type="{{ $q->type }}">
                <legend><span class="n en">{{ $qi + 1 }}</span>{{ $q->text }} <small class="en">({{ $q->points }} {{ $q->points > 1 ? __('علامات') : __('علامة') }})</small></legend>
                @if ($q->type === 'short')
                  <textarea name="a[{{ $q->id }}]" rows="3" placeholder="{{ __('اكتب إجابتك') }}"></textarea>
                @else
                  @foreach ($q->choices() as $ci => $c)
                    <label class="opt"><input type="{{ $q->type === 'multi' ? 'checkbox' : 'radio' }}" name="a[{{ $q->id }}]{{ $q->type === 'multi' ? '[]' : '' }}" value="{{ $ci }}"><span>{{ $c }}</span></label>
                  @endforeach
                  @if ($q->type === 'multi')<small class="muted">{{ __('اختار كل الإجابات الصحيحة') }}</small>@endif
                @endif
              </fieldset>
            @endforeach
            <div><button class="btn b-p" type="submit"><x-icon name="send" />{{ __('سلّم الاختبار') }}</button></div>
          </form>
        @elseif ($canSubmit)
          <div class="qstart">
            <p>{{ __('الاختبار فيه') }} <b class="en">{{ $qs->count() }}</b> {{ $qs->count() > 2 && $qs->count() < 11 ? __('أسئلة') : __('سؤال') }}@if ($m->time_limit) {{ __('ووقته') }} <b class="en">{{ $m->time_limit }}</b> {{ __('دقيقة، والوقت بيبلّش أول ما تضغط «ابدأ»') }}@endif{{ __('. بتقدر تسلّمه مرة وحدة.') }}</p>
            <button class="btn b-p" type="button" data-start-quiz="{{ $m->id }}"><x-icon name="play" />{{ __('ابدأ الاختبار') }}</button>
          </div>
        @elseif ($closed)
          <p class="muted">{{ __('انتهى موعد هالاختبار. تواصل مع مدرّبك لو بدك تقدّمه.') }}</p>
        @endif
      @else
        @if ($sent)
          <div class="subm {{ $sub->isGraded() ? 'graded' : '' }}">
            <div class="ch"><h3><x-icon name="check-c" />{{ __('تسليمك') }}</h3><small class="muted">{{ AdminData::date($sub->submitted_at) }}</small></div>
            @if ($sub->body)<p class="txt">{!! nl2br(e($sub->body)) !!}</p>@endif
            @if ($sub->link)<a class="lnk en" href="{{ $sub->link }}" target="_blank" rel="noopener"><x-icon name="globe" />{{ \Illuminate\Support\Str::limit($sub->link, 60) }}</a>@endif
            @if ($sub->file)<a class="lnk" href="{{ route('dashboard.submission', $sub) }}"><x-icon name="download" />{{ $sub->file_name ?: __('الملف المرفوع') }}</a>@endif
            @if ($sub->isGraded())
              <div class="fbk"><b>{{ __('علامتك:') }} <span class="en">{{ $sub->grade }}</span> {{ __('من') }} <span class="en">{{ $m->max_grade }}</span></b>@if ($sub->feedback)<p>{!! nl2br(e($sub->feedback)) !!}</p>@endif</div>
            @else
              <p class="muted" style="font-size:13px">{{ __('المدرّب بيصحّح تسليمك. بتقدر تعدّله لحد ما تنزل العلامة.') }}</p>
            @endif
          </div>
        @endif

        @if ($canSubmit)
          <form class="tform" data-task="{{ $m->id }}" data-kind="{{ $kind }}" @if ($sent) hidden @endif novalidate>
            @if ($kind === 'video')
              <input type="file" name="file" accept="video/*" data-up data-up-max="200" data-up-hint="{{ __('فيديو MP4 أو MOV، حتى 200 ميغا') }}" @if ($sub?->file) data-up-name="{{ $sub->file_name }}" @endif>
              <label class="f">{{ __('أو حط رابط الفيديو (يوتيوب، درايف…)') }}<input name="link" type="url" dir="ltr" class="en" value="{{ $sub?->link }}" placeholder="https://"></label>
              <label class="f">{{ __('ملاحظاتك (اختياري)') }}<textarea name="body" rows="3">{{ $sub?->body }}</textarea></label>
            @elseif ($kind === 'link')
              <label class="f">{{ __('الرابط') }}<input name="link" type="url" dir="ltr" class="en" value="{{ $sub?->link }}" placeholder="https://"></label>
              <label class="f">{{ __('ملاحظاتك (اختياري)') }}<textarea name="body" rows="3">{{ $sub?->body }}</textarea></label>
            @elseif ($kind === 'text')
              <label class="f">{{ __('إجابتك') }}<textarea name="body" rows="7" placeholder="{{ __('اكتب إجابتك هون') }}">{{ $sub?->body }}</textarea></label>
            @else
              <input type="file" name="file" data-up data-up-max="50" data-up-hint="{{ __('PDF، Word، صور أو غيرها، حتى 50 ميغا') }}" @if ($sub?->file) data-up-name="{{ $sub->file_name }}" @endif>
              <label class="f">{{ __('ملاحظاتك (اختياري)') }}<textarea name="body" rows="3" placeholder="{{ __('أي ملاحظة على التسليم') }}">{{ $sub?->body }}</textarea></label>
            @endif
            <span class="er" data-e="body"></span><span class="er" data-e="file"></span><span class="er" data-e="link"></span>
            <div><button class="btn b-p" type="submit"><x-icon name="send" />{{ $sent ? __('حفظ التعديل') : __('سلّم المهمة') }}</button></div>
          </form>
          @if ($sent)<button class="btn b-o b-s" type="button" data-edit-sub>{{ __('تعديل التسليم') }}</button>@endif
        @elseif (! $sent && $closed)
          <p class="muted">{{ __('انتهى موعد تسليم هالمهمة. تواصل مع مدرّبك لو بدك تسلّم متأخر.') }}</p>
        @endif
      @endif
    </div>
  @endif
</article>
