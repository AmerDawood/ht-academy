{{-- خطوة وحدة بصفحة الدورة: درس (فيديو، درس مكتوب، جلسة، اختبار، ملف) أو مهمة. $st من Learning::outline --}}
@php
    use App\Support\Learning;
    use App\Support\AdminData;
    use Illuminate\Support\Facades\Storage;
    $m = $st['model'];
    [$ic, $tn] = Learning::TYPES[$st['type']];
@endphp
<article class="step" id="s-{{ $st['key'] }}" data-key="{{ $st['key'] }}" data-kind="{{ $st['kind'] }}" hidden>
  @if ($st['kind'] === 'lesson')
    @php
        $type = $st['type'];
        $url = $m->video_url;
        $att = $m->attachment ? Storage::disk('public')->url($m->attachment) : null;
        // الفيديو: رابط يوتيوب/فيميو، رابط ملف فيديو، أو ملف فيديو مرفوع
        $embed = $type === 'video' ? Learning::embedUrl($url) : null;
        $direct = $type === 'video' ? (Learning::isDirectVideo($url) ? $url : ($att && Learning::isDirectVideo($m->attachment) ? $att : null)) : null;
        $player = $embed || $direct;
        $attIsPlayer = $direct && $direct === $att;
        $btn = match ($type) {
            'live' => $url ? ['users', 'ادخل الجلسة', $url] : null,
            'quiz' => $url ? ['quiz', 'ابدأ الاختبار', $url] : null,
            'video' => $url && ! $player ? ['play', 'افتح الفيديو', $url] : null,
            'file' => $att ? ['download', 'حمّل الملف', $att] : null,
            default => null,
        };
    @endphp
    @if ($embed)
      <div class="media"><iframe data-src="{{ $embed }}" title="{{ $m->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
    @elseif ($direct)
      <div class="media"><video controls preload="none" data-src="{{ $direct }}"></video></div>
    @else
      <div class="banner t-{{ $type }}"><span class="bi"><x-icon :name="$ic" /></span><div><small>الخطوة {{ $n }} · {{ $st['section'] }}</small><b>{{ $tn }}@if ($m->duration) · {{ $m->duration }}@endif</b></div>
        @if ($btn)
          <a class="btn b-m" href="{{ $btn[2] }}" target="_blank" rel="noopener" @if ($type === 'file') download @endif><x-icon :name="$btn[0]" />{{ $btn[1] }}</a>
        @endif
      </div>
    @endif
    <div class="sbody">
      @if ($player)<div class="sh"><span class="pill"><x-icon :name="$ic" />{{ $tn }}</span><small class="muted">الخطوة {{ $n }} · {{ $st['section'] }}@if ($m->duration) · {{ $m->duration }}@endif</small></div>@endif
      <h2>{{ $m->title }}</h2>
      @if ($type === 'live' && ($m->starts_at || $m->location))
        <div class="meta">
          @if ($m->starts_at)<span><x-icon name="calendar" />{{ $m->starts_at->locale('ar')->translatedFormat('l j F') }}</span><span><x-icon name="clock" /><span class="en">{{ $m->starts_at->format('g:i') }}</span> {{ $m->starts_at->format('A') === 'AM' ? 'صباحًا' : 'مساءً' }}</span>@endif
          @if ($m->location)<span><x-icon name="map-pin" />{{ $m->location }}</span>@endif
          @if ($url)<span><x-icon name="users" />أونلاين</span>@endif
        </div>
      @endif
      @if ($m->description)<div class="txt">{!! nl2br(e($m->description)) !!}</div>@endif
      @if ($att && ! $attIsPlayer && $type !== 'file')
        <a class="att" href="{{ $att }}" target="_blank" rel="noopener" download><span class="ico ext">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::limit(pathinfo($m->attachment, PATHINFO_EXTENSION) ?: 'file', 4, '')) }}</span><span><b>مرفق الخطوة</b><small>{{ basename($m->attachment) }}</small></span><x-icon name="download" /></a>
      @endif
      @if (! $m->description && ! $att && ! $url && ! $m->starts_at && ! $m->location)
        <p class="muted">المدرّب ما أضاف تفاصيل لهالخطوة. علّمها مكتملة لما تخلّصها بالقاعة أو مع مدرّبك.</p>
      @endif
    </div>
  @else
    @php
        $sub = $subs->get($m->id);
        $att = $m->attachment ? Storage::disk('public')->url($m->attachment) : null;
        $closed = ! $m->allow_late && $m->due_date && $m->due_date->endOfDay()->isPast();
        $canSubmit = $enrollment->status === 'active' && ! $sub?->isGraded() && (! $closed || $sub);
    @endphp
    <div class="banner t-task"><span class="bi"><x-icon name="edit" /></span><div><small>الخطوة {{ $n }} · {{ $st['section'] }}</small><b>مهمة للتسليم</b></div>
      @if ($sub?->isGraded())<span class="grade"><b class="en">{{ $sub->grade }}/{{ $m->max_grade }}</b><small>علامتك</small></span>@elseif ($sub)<span class="pill ok">سلّمت</span>@elseif ($closed)<span class="pill bd">انتهى الموعد</span>@else<span class="pill wr">بانتظار تسليمك</span>@endif
    </div>
    <div class="sbody">
      <h2>{{ $m->title }}</h2>
      <div class="meta"><span><x-icon name="calendar" />التسليم: {{ $m->due_date ? AdminData::date($m->due_date) : 'بدون موعد' }}</span><span><x-icon name="award" />العلامة من <span class="en">{{ $m->max_grade }}</span></span><span><x-icon name="upload" />{{ $m->submission_type }}</span>@if ($m->allow_late)<span><x-icon name="clock" />التسليم المتأخر مسموح</span>@endif</div>
      @if ($m->instructions)<div class="txt">{!! nl2br(e($m->instructions)) !!}</div>@endif
      @if ($att)
        <a class="att" href="{{ $att }}" target="_blank" rel="noopener" download><span class="ico ext">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::limit(pathinfo($m->attachment, PATHINFO_EXTENSION) ?: 'file', 4, '')) }}</span><span><b>ملف المهمة من المدرّب</b><small>{{ basename($m->attachment) }}</small></span><x-icon name="download" /></a>
      @endif

      @if ($sub)
        <div class="subm {{ $sub->isGraded() ? 'graded' : '' }}">
          <div class="ch"><h3><x-icon name="check-c" />تسليمك</h3><small class="muted">{{ AdminData::date($sub->submitted_at) }}</small></div>
          @if ($sub->body)<p class="txt">{!! nl2br(e($sub->body)) !!}</p>@endif
          @if ($sub->file)<a class="lnk" href="{{ route('dashboard.submission', $sub) }}"><x-icon name="download" />{{ $sub->file_name ?: 'الملف المرفوع' }}</a>@endif
          @if ($sub->isGraded())
            <div class="fbk"><b>علامتك: <span class="en">{{ $sub->grade }}</span> من <span class="en">{{ $m->max_grade }}</span></b>@if ($sub->feedback)<p>{!! nl2br(e($sub->feedback)) !!}</p>@endif</div>
          @else
            <p class="muted" style="font-size:13px">المدرّب بيصحّح تسليمك. بتقدر تعدّله لحد ما تنزل العلامة.</p>
          @endif
        </div>
      @endif

      @if ($canSubmit)
        <form class="tform" data-task="{{ $m->id }}" @if ($sub) hidden @endif novalidate>
          <label class="f">إجابتك<textarea name="body" rows="5" placeholder="اكتب إجابتك أو ملاحظاتك على التسليم">{{ $sub?->body }}</textarea></label>
          <label class="drop"><input type="file" name="file"><x-icon name="upload" /><span>{{ $sub?->file ? 'استبدل الملف المرفوع' : 'ارفع ملف (اختياري)' }}</span><small>حتى 50 ميغا</small></label>
          <span class="er" data-e="body"></span><span class="er" data-e="file"></span>
          <div><button class="btn b-p" type="submit"><x-icon name="send" />{{ $sub ? 'حفظ التعديل' : 'سلّم المهمة' }}</button></div>
        </form>
        @if ($sub)<button class="btn b-o b-s" type="button" data-edit-sub>تعديل التسليم</button>@endif
      @elseif (! $sub && $closed)
        <p class="muted">انتهى موعد تسليم هالمهمة. تواصل مع مدرّبك لو بدك تسلّم متأخر.</p>
      @endif
    </div>
  @endif
</article>
