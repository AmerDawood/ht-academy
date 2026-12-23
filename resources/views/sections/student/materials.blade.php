{{-- المواد التعليمية: ملفات الدورات ومرفقات الدروس --}}
@php $mats = collect($d['materials']); $c = $d['continue']; @endphp
<section class="view" id="v-materials">
  @if ($mats->pluck('course')->unique()->count() > 1)
    <div class="chips" id="mFilter">
      <button class="chip" aria-pressed="true" data-f="all">{{ __('كل الدورات') }}</button>
      @foreach ($mats->unique('course') as $m)<button class="chip" aria-pressed="false" data-f="{{ $m['course'] }}">{{ $m['courseTitle'] }}</button>@endforeach
    </div>
  @endif
  <div class="g">
    <div class="card s8">
      <div class="ch"><h3><x-icon name="book" />{{ __('مواد الدورة') }}</h3><span class="pill" id="mCount"><span class="en">{{ $mats->count() }}</span> {{ __('ملف') }}</span></div>
      <div class="lst" id="mList">
        @forelse ($mats as $m)
          <div class="li" data-c="{{ $m['course'] }}" data-q="{{ $m['name'] }}"><span class="ico ext">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::limit($m['ext'], 4, '')) }}</span><div class="bd"><p>{{ $m['name'] }}</p><small>{{ $m['meta'] }} · {{ $m['courseTitle'] }}</small></div><a class="btn b-o b-s" href="{{ $m['url'] }}" target="_blank" rel="noopener" download><x-icon name="download" />{{ __('تحميل') }}</a></div>
        @empty
          <p class="empty">{{ __('لسا ما انضافت ملفات لدوراتك. أول ما يرفع مدرّبك ملف بيظهر هون.') }}</p>
        @endforelse
      </div>
    </div>
    <div class="card s4" style="--d:80ms">
      <div class="ch"><h3><x-icon name="play" />{{ __('كمّل من حيث وقفت') }}</h3></div>
      @if ($c)
        <a class="resume" href="{{ $c['url'] }}">
          <img src="{{ $c['img'] }}" alt="">
          <span class="ov"><span class="pb"><x-icon name="play-f" /></span><span><b>{{ $c['next'] ?? $c['title'] }}</b><small>{{ $c['nextType'] ? $c['nextType'].' · ' : '' }}{{ $c['title'] }}</small></span></span>
        </a>
        <div class="bar" style="margin-top:12px"><i data-w="{{ $c['percent'] }}"></i></div>
        <p class="muted" style="font-size:13px;margin-top:8px"><span class="en">{{ $c['done'] }}</span> {{ __('من') }} <span class="en">{{ $c['total'] }}</span> {{ __('خطوة') }}</p>
      @endif
    </div>
  </div>
</section>
