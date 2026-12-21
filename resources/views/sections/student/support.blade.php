{{-- الدعم والتواصل: رسالة بتوصل لرسائل لوحة الإدارة --}}
<section class="view" id="v-support">
  <div class="g">
    <div class="card s7">
      <div class="ch"><h3><x-icon name="send" />أرسل سؤالك</h3></div>
      <form class="fm" id="supForm" novalidate>
        <label class="f">الموضوع<select name="topic"><option>سؤال عن درس</option><option>التسجيل بدورة</option><option>المهام والعلامات</option><option>الشهادات</option><option>المدفوعات</option><option>مشكلة تقنية</option><option>غير ذلك</option></select></label>
        <label class="f">الدورة<select name="course"><option value="">بدون دورة محددة</option>@foreach (collect($d['courses'])->pluck('title')->concat(collect($d['requests'])->pluck('title'))->unique() as $t)<option>{{ $t }}</option>@endforeach</select></label>
        <label class="f full">رسالتك<textarea name="body" placeholder="اكتب سؤالك هون، وبنرد عليك خلال يوم عمل."></textarea><span class="er" data-e="body"></span></label>
        <div class="full"><button class="btn b-p" type="submit"><x-icon name="send" />إرسال</button></div>
      </form>
    </div>
    <div class="s5" style="display:flex;flex-direction:column;gap:18px">
      @if ($d['trainers'])
        <div class="card" style="--d:80ms"><div class="ch"><h3><x-icon name="users" />مدرّبيك</h3></div><div class="lst">
          @foreach ($d['trainers'] as $t)
            <div class="li"><span class="av" style="width:40px;height:40px;font-size:14px">{{ $t['ini'] }}</span><div class="bd"><p>{{ $t['name'] }}</p><small>{{ $t['title'] }}</small></div></div>
          @endforeach
        </div></div>
      @endif
      <div class="card" style="--d:140ms"><div class="ch"><h3><x-icon name="chat" />رسائلك السابقة</h3></div><div class="lst" id="tickets">
        @forelse ($d['tickets'] as $t)
          <div class="li tk"><span class="ico"><x-icon name="chat" /></span><div class="bd"><p>{{ $t['subject'] }}</p><small>{{ $t['replied'] ? 'تم الرد' : 'قيد المتابعة' }} · {{ $t['when'] }}</small>@if ($t['reply'])<blockquote>{{ $t['reply'] }}</blockquote>@endif</div><span class="pill {{ $t['replied'] ? 'ok' : 'wr' }}">{{ $t['replied'] ? 'مغلق' : 'مفتوح' }}</span></div>
        @empty
          <p class="empty" style="padding:14px 6px">لسا ما بعتت رسائل. أي سؤال بتبعته بيظهر هون مع ردّنا.</p>
        @endforelse
      </div></div>
    </div>
  </div>
</section>
