{{-- الفوتر: نبذة، روابط، بيانات التواصل --}}
@php
    $contact = config('academy.contact');
    $href = fn ($item) => route($item['route']).(isset($item['hash']) ? '#'.$item['hash'] : '');
@endphp
<footer class="ftr">
    <div class="wrap">
        <div class="cols">
            <div>
                <img class="lg" src="{{ asset('assets/img/logo-horizontal-white.png') }}" alt="{{ config('academy.full_name') }}" width="280" height="76">
                <p>{{ config('academy.about') }}</p>
                <div class="soc">
                    @foreach (config('academy.social') as $social)
                        <a href="{{ $social['url'] }}" aria-label="{{ $social['label'] }}"><x-icon :name="$social['icon']" /></a>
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
                <h4>تواصل معنا</h4>
                <ul class="ct">
                    <li><x-icon name="phone" /><span class="en">{{ $contact['phone'] }}</span></li>
                    <li><x-icon name="wa" /><span class="en">{{ $contact['whatsapp'] }}</span></li>
                    <li><x-icon name="mail" /><span class="en">{{ $contact['email'] }}</span></li>
                    <li><x-icon name="map-pin" /><span>{{ $contact['address'] }}</span></li>
                </ul>
                <p class="ph-note">بيانات التواصل تجريبية وتُستبدل بالفعلية.</p>
            </div>
        </div>

        <div class="bt">
            <span>© <span data-year>{{ date('Y') }}</span> {{ config('academy.full_name') }}. جميع الحقوق محفوظة.</span>
            <nav>
                @foreach (config('academy.legal_links') as $link)
                    <a href="{{ route($link['route']) }}">{{ $link['label'] }}</a>
                @endforeach
            </nav>
        </div>
    </div>
</footer>
