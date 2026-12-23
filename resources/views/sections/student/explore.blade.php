{{-- الدورات المتاحة للتقديم --}}
@php $cats = collect($d['catalog'])->pluck('catSlug')->filter()->unique(); @endphp
<section class="view" id="v-explore">
  @if ($d['catalog'])
    <div class="chips" id="xFilter">
      <button class="chip" aria-pressed="true" data-f="all">{{ __('الكل') }}</button>
      @foreach ($d['categories'] as $cat)
        @if ($cats->contains($cat['id']))<button class="chip" aria-pressed="false" data-f="{{ $cat['id'] }}">{{ $cat['t'] }}</button>@endif
      @endforeach
    </div>
    <div class="cg" id="xGrid">
      @foreach ($d['catalog'] as $i => $c)
        @include('sections.student.partials.catalog-card', ['c' => $c, 'i' => min($i, 6)])
      @endforeach
    </div>
  @else
    <div class="card"><p class="empty">{{ __('ما في دورات مفتوحة للتسجيل حاليًا. تابعنا، وبنعلن عن الدفعات الجاية قريبًا.') }}</p></div>
  @endif
</section>
