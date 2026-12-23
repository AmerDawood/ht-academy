{{-- الفوتر: نبذة، روابط، بيانات التواصل --}}
@php
    // النبذة والسوشال من «محتوى الموقع»، وبيانات التواصل من «الإعدادات» بلوحة الإدارة
    $content = \App\Support\SiteContent::section('footer');
    $contact = \App\Support\SiteContent::academyShown();
    $href = fn ($item) => route($item['route']).(isset($item['hash']) ? '#'.$item['hash'] : '');
@endphp
<footer class="ftr">
    <div class="wrap">
        <div class="cols">
            <div>
                <img class="lg" src="{{ asset('assets/img/logo-horizontal-white.png') }}" alt="{{ config('academy.full_name') }}" width="280" height="76">
                <p>{{ $content['f']['about'] ?? config('academy.about') }}</p>
                <div class="soc">
                    @foreach ($content['l'] as $social)
                        <a href="{{ \App\Support\SiteContent::link($social['tag'] ?? '#') }}" aria-label="{{ $social['t'] }}" target="_blank" rel="noopener"><x-icon :name="$social['ic'] ?? 'send'" /></a>
                    @endforeach
                </div>
            </div>

            @foreach (config('academy.footer') as $heading => $links)
                <div>
                    <h4>{{ $heading }}</h4>
                    <ul>
                        @foreach ($links as $link)
                            <li><a href="{{ $href($link) }}">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div>
                <h4>{{ __('تواصل معنا') }}</h4>
                <ul class="ct">
                    <li><x-icon name="phone" /><span class="en">{{ $contact['phone'] }}</span></li>
                    <li><x-icon name="wa" /><span class="en">{{ $contact['whatsapp'] }}</span></li>
                    <li><x-icon name="mail" /><span class="en">{{ $contact['email'] }}</span></li>
                    <li><x-icon name="map-pin" /><span>{{ $contact['address'] }}</span></li>
                </ul>
                @if (! empty($content['f']['note']))
                    <p class="ph-note">{{ $content['f']['note'] }}</p>
                @endif
            </div>
        </div>

        <div class="bt">
            <span>© <span data-year>{{ date('Y') }}</span> {{ $contact['full_name'] }}. {{ $content['f']['rights'] ?? __('جميع الحقوق محفوظة.') }}</span>
            <nav>
                @foreach (config('academy.legal_links') as $link)
                    <a href="{{ route($link['route']) }}">{{ $link['label'] }}</a>
                @endforeach
                <x-lang-switch class="in-foot" />
            </nav>
        </div>
    </div>
</footer>
