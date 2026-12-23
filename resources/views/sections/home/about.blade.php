{{-- من نحن: صورة + نبذة عن الأكاديمية (النص من الملف التعريفي) --}}
@php
    // النصوص والصورة والمزايا من «محتوى الموقع»
    $f = $c['f'];
    $facts = array_map(fn ($i) => [$i['ic'] ?? 'check-c', $i['t'], $i['s'] ?? ''], $c['l']);
@endphp
<section class="sec about" id="about">
    <div class="wrap">
        <x-section-head :tag="$f['tag']" :title="$f['title']" />

        <div class="about-grid">
            <div class="about-media rv">
                <div class="about-photo"><img src="{{ \App\Support\SiteContent::image($f['img'], false) }}" alt="{{ __('مدرّب بالزي الطبي') }}" loading="lazy" width="720" height="865"></div>
                <div class="about-badge"><span class="i"><x-icon name="steth" /></span><span><b>{{ $f['badge'] }}</b><small>{{ $f['badge_s'] }}</small></span></div>
            </div>

            <div class="about-text rv">
                <p class="lead">{{ $f['lead'] }}</p>
                @if ($f['p1'])<p>{{ $f['p1'] }}</p>@endif
                @if ($f['p2'])<p>{{ $f['p2'] }}</p>@endif

                <div class="about-facts">
                    @foreach ($facts as [$icon, $title, $text])
                        <div><span class="i"><x-icon :name="$icon" /></span><span><b>{{ $title }}</b><small>{{ $text }}</small></span></div>
                    @endforeach
                </div>

                <div class="about-cta">
                    <x-button :href="route('courses.index')" arrow>{{ __('تصفّح الدورات') }}</x-button>
                    <x-button variant="o" :href="route('contact')">{{ __('تواصل معنا') }}</x-button>
                </div>
            </div>
        </div>
    </div>
</section>
