{{-- صفحة المدرّب بعد الدخول: دوراته وعدد طلابه --}}
<x-layouts.app :title="__('صفحة المدرّب')" page="trainer-home" :fab="false">
    <x-page-hero :title="__('أهلاً، :name', ['name' => $trainer->name])" :text="$trainer->title ? \App\Support\Lang::t($trainer->title) : __('هون بتلاقي الدورات اللي بتدرّبها.')" :crumbs="[['label' => __('صفحة المدرّب')]]">
        <form method="POST" action="{{ route('trainer.logout') }}" class="tr-out">@csrf
            <button class="btn b-o b-s" type="submit"><x-icon name="logout" />{{ __('تسجيل الخروج') }}</button>
        </form>
    </x-page-hero>

    <section class="sec" style="padding-top:20px">
        <div class="wrap">
            <h2 class="tr-h">{{ __('دوراتي') }} <span class="en">({{ $courses->count() }})</span></h2>
            @if ($courses->isEmpty())
                <p class="tr-empty">{{ __('لسا ما في دورات مربوطة فيك. إدارة الأكاديمية بتربطك بدوراتك من لوحة الإدارة.') }}</p>
            @else
                <div class="tr-grid">
                    @foreach ($courses as $c)
                        <article class="tr-c">
                            <img src="{{ $c->imageUrl() }}" alt="" loading="lazy">
                            <div class="bd">
                                @if ($c->category)<span class="cat">{{ \App\Support\Lang::t($c->category->name) }}</span>@endif
                                <h3>{{ \App\Support\Lang::title($c) }}</h3>
                                <div class="meta">
                                    <span><x-icon name="users" /><span class="en">{{ $c->students }}</span> {{ __('طالب') }}</span>
                                    @if ($c->pending)<span><x-icon name="clock" /><span class="en">{{ $c->pending }}</span> {{ __('طلب بانتظار الموافقة') }}</span>@endif
                                    @if ($c->hours)<span><x-icon name="clock" /><span class="en">{{ $c->hours }}</span> {{ __('ساعة') }}</span>@endif
                                </div>
                                @if (in_array($c->status, ['published', 'closed'], true))
                                    <a class="lnk" href="{{ route('courses.show', $c->slug) }}">{{ __('صفحة الدورة بالموقع') }}</a>
                                @else
                                    <span class="pill">{{ __('مسودة') }}</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
