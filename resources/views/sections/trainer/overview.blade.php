{{-- لوحة المدرّب: نظرة عامة (أرقام، دوراتي، بانتظارك، الجلسات الجاية) --}}
<section class="view" id="v-overview">
  <div class="ph"><div><h2 id="tHello">{{ __('أهلاً') }}</h2><p>{{ __('هون بتضيف محتوى دوراتك ومهامها، وبتتابع طلابك وتصحّح تسليماتهم.') }}</p></div>
    <div class="acts"><a class="btn b-o" href="#students"><x-icon name="users" />{{ __('طلابي') }}</a><a class="btn b-p" href="#grading"><x-icon name="edit" />{{ __('التصحيح') }}</a></div></div>
  <div class="g k" id="tK"></div>
  <div class="g" style="margin-top:18px">
    <div class="card s8" style="--d:120ms">
      <div class="ch"><h3><x-icon name="layers" />{{ __('دوراتي') }}</h3><a class="lnk" href="#courses">{{ __('كل دوراتي') }}<x-icon name="arrow-l" /></a></div>
      <div class="lst" id="tOvC"></div>
    </div>
    <div class="s4" style="display:flex;flex-direction:column;gap:18px">
      <div class="card todo" style="--d:180ms">
        <div class="ch"><h3><x-icon name="bell" />{{ __('بانتظارك') }}</h3></div>
        <div class="lst" id="todo"></div>
      </div>
      <div class="card" style="--d:220ms">
        <div class="ch"><h3><x-icon name="calendar" />{{ __('جلساتك الجاية') }}</h3></div>
        <div class="lst" id="tLive"></div>
      </div>
    </div>
  </div>
</section>
