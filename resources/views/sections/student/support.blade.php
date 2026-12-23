{{-- الدعم والتواصل: رسالة بتوصل لرسائل لوحة الإدارة --}}
<section class="view" id="v-support">
  <div class="g">
    <div class="card s7">
      <div class="ch"><h3><x-icon name="send" />{{ __('أرسل سؤالك') }}</h3></div>
      <form class="fm" id="supForm" novalidate>
        <label class="f">{{ __('الموضوع') }}<select name="topic"><option>{{ __('سؤال عن درس') }}</option><option>{{ __('التسجيل بدورة') }}</option><option>{{ __('المهام والعلامات') }}</option><option>{{ __('الشهادات') }}</option><option>{{ __('المدفوعات') }}</option><option>{{ __('مشكلة تقنية') }}</option><option>{{ __('غير ذلك') }}</option></select></label>
        <label class="f">{{ __('الدورة') }}<select name="course"><option value="">{{ __('بدون دورة محددة') }}</option>@foreach (collect($d['courses'])->pluck('title')->concat(collect($d['requests'])->pluck('title'))->unique() as $t)<option>{{ $t }}</option>@endforeach</select></label>
        <label class="f full">{{ __('رسالتك') }}<textarea name="body" placeholder="{{ __('اكتب سؤالك هون، وبنرد عليك خلال يوم عمل.') }}"></textarea><span class="er" data-e="body"></span></label>
        <div class="full"><button class="btn b-p" type="submit"><x-icon name="send" />{{ __('إرسال') }}</button></div>
      </form>
    </div>
    <div class="s5" style="display:flex;flex-direction:column;gap:18px">
      @if ($d['trainers'])
        <div class="card" style="--d:80ms"><div class="ch"><h3><x-icon name="users" />{{ __('مدرّبيك') }}</h3></div><div class="lst">
          @foreach ($d['trainers'] as $t)
            <div class="li"><span class="av" style="width:40px;height:40px;font-size:14px">{{ $t['ini'] }}</span><div class="bd"><p>{{ $t['name'] }}</p><small>{{ $t['title'] }}</small></div></div>
          @endforeach
        </div></div>
      @endif
      <div class="card" style="--d:140ms"><div class="ch"><h3><x-icon name="chat" />{{ __('رسائلك السابقة') }}</h3></div><div class="lst" id="tickets">
        @forelse ($d['tickets'] as $t)
          <div class="li tk"><span class="ico"><x-icon name="chat" /></span><div class="bd"><p>{{ $t['subject'] }}</p><small>{{ $t['replied'] ? __('تم الرد') : __('قيد المتابعة') }} · {{ $t['when'] }}</small>@if ($t['reply'])<blockquote>{{ $t['reply'] }}</blockquote>@endif</div><span class="pill {{ $t['replied'] ? 'ok' : 'wr' }}">{{ $t['replied'] ? __('مغلق') : __('مفتوح') }}</span></div>
        @empty
          <p class="empty" style="padding:14px 6px">{{ __('لسا ما بعتت رسائل. أي سؤال بتبعته بيظهر هون مع ردّنا.') }}</p>
        @endforelse
      </div></div>
    </div>
  </div>
</section>
