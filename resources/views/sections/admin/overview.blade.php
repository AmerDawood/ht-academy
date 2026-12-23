{{-- نظرة عامة: إحصائيات + شارت الإيرادات والتسجيلات + المهام المعلّقة --}}
<section class="view" id="v-overview">
  <div class="ph"><div><h2>{{ __('نظرة عامة') }}</h2><p>{{ __('ملخص أداء الأكاديمية هذا الشهر') }}</p></div>
    <div class="acts"><a class="btn b-o" href="#reports"><x-icon name="chart" />{{ __('التقارير') }}</a><button class="btn b-p" data-act="new-course"><x-icon name="plus" />{{ __('دورة جديدة') }}</button></div></div>
  <div class="g k" id="kpis"></div>
  <div class="g" style="margin-top:18px">
    <div class="card s8" style="--d:120ms">
      <div class="ch"><h3><x-icon name="chart" />{{ __('الإيرادات') }}</h3><div class="seg" id="revRange"><button aria-pressed="false" data-r="6">{{ __('6 شهور') }}</button><button aria-pressed="true" data-r="12">{{ __('12 شهر') }}</button></div></div>
      <div class="kv"><div><b class="en" id="revTotal"></b><small>{{ __('إجمالي الفترة (₪)') }}</small></div><div><b class="en up" id="revGrowth"></b><small>{{ __('ديسمبر مقارنة بنوفمبر') }}</small></div></div>
      <div class="chart" id="revChart"></div>
    </div>
    <div class="card s4" style="--d:180ms">
      <div class="ch"><h3><x-icon name="users" />{{ __('حالات الطلاب') }}</h3><a class="lnk" href="#students">{{ __('كل الطلاب') }}<x-icon name="arrow-l" /></a></div>
      <div class="kv"><div><b class="en" id="stuTotal"></b><small>{{ __('طالب مسجّل') }}</small></div></div>
      <div class="stk" id="stuStk"></div>
      <div class="leg" id="stuLeg"></div>
      <div class="ch" style="margin:18px 0 8px"><h3 style="font-size:15px"><x-icon name="user-plus" />{{ __('التسجيلات الجديدة شهريًا') }}</h3></div>
      <div class="chart" id="enrChart" style="height:120px"></div>
    </div>
  </div>
  <div class="g" style="margin-top:18px">
    <div class="card s4 todo" style="--d:220ms">
      <div class="ch"><h3><x-icon name="bell" />{{ __('بانتظارك') }}</h3></div>
      <div class="lst" id="todo"></div>
    </div>
    <div class="card s8" style="--d:260ms">
      <div class="ch"><h3><x-icon name="layers" />{{ __('الدورات الأعلى تسجيلًا') }}</h3><a class="lnk" href="#courses">{{ __('إدارة الدورات') }}<x-icon name="arrow-l" /></a></div>
      <div class="tw"><table class="stack"><thead><tr><th>{{ __('الدورة') }}</th><th>{{ __('الطلاب') }}</th><th>{{ __('الإيراد') }}</th><th>{{ __('التقييم') }}</th></tr></thead><tbody id="topC"></tbody></table></div>
    </div>
  </div>
</section>
