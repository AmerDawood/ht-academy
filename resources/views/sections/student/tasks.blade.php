{{-- المهام والنتائج --}}
@php $T = $d['tasks']; @endphp
<section class="view" id="v-tasks">
  <div class="g">
    @forelse ($T['upcoming'] as $i => $t)
      <div class="card s6" style="--d:{{ min($i, 5) * 70 }}ms" data-q="{{ $t['title'] }}">
        <div class="ch"><h3><x-icon name="edit" />{{ $t['title'] }}</h3>@if ($t['late'])<span class="pill bd">فات الموعد</span>@else<span class="pill wr">بانتظارك</span>@endif</div>
        <p class="muted" style="font-size:14px">{{ $t['course'] }}</p>
        <div class="meta" style="margin:10px 0 14px"><span><x-icon name="calendar" />التسليم: {{ $t['due'] }}</span><span><x-icon name="award" />العلامة من <span class="en">{{ $t['grade'] }}</span></span><span><x-icon name="upload" />{{ $t['how'] }}</span></div>
        <a class="btn b-p b-s" href="{{ $t['url'] }}"><x-icon name="send" />افتح المهمة وسلّم</a>
      </div>
    @empty
      <div class="card s12"><p class="empty" style="padding:18px">ما عندك مهام بانتظارك هلأ. أي مهمة جديدة بيضيفها مدرّبك بتظهر هون.</p></div>
    @endforelse
  </div>
  <div class="card" style="margin-top:18px;--d:160ms">
    <div class="ch"><h3><x-icon name="quiz" />سجل التسليمات والعلامات</h3>@if ($T['avg'] !== null)<span class="pill ok">المعدّل <span class="en">{{ $T['avg'] }}%</span></span>@endif</div>
    @if ($T['results'])
      <div class="tw"><table class="stack"><thead><tr><th>المهمة</th><th>الدورة</th><th>تاريخ التسليم</th><th>العلامة</th><th>الحالة</th></tr></thead><tbody>
        @foreach ($T['results'] as $r)
          <tr><td><b><a href="{{ $r['url'] }}">{{ $r['title'] }}</a></b>@if ($r['feedback'])<small class="muted fb">ملاحظة المدرّب: {{ $r['feedback'] }}</small>@endif</td><td>{{ $r['course'] }}</td><td>{{ $r['when'] }}</td>
            <td>@if ($r['graded'])<div class="mini"><div class="bar"><i data-w="{{ $r['percent'] }}"></i></div><b class="en">{{ $r['grade'] }}/{{ $r['max'] }}</b></div>@else — @endif</td>
            <td>@if ($r['graded'])<span class="pill ok">تم التصحيح</span>@else<span class="pill wr">قيد التصحيح</span>@endif</td></tr>
        @endforeach
      </tbody></table></div>
    @else
      <p class="empty">لسا ما سلّمت أي مهمة.</p>
    @endif
  </div>
</section>
