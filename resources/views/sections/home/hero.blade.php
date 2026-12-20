{{-- الهيرو: أعمدة صور متحركة بالخلفية + العنوان + البحث --}}
@php
    // كل عمود صور بيتكرر مرتين عشان الحركة تكون متصلة
    $columns = [
        ['03', '07', '01', '09', '05'],
        ['01', '05', '09', '03', '07'],
        ['02', '06', '10', '04', '08'],
        ['07', '03', '08', '01', '10'],
        ['04', '10', '02', '06', '09'],
        ['09', '01', '05', '07', '03'],
        ['08', '04', '06', '10', '02'],
    ];
    $trust = [
        ['shield', 'شهادات بتحقق إلكتروني QR'],
        ['flask', 'مختبر مهارات ومحاكيات'],
        ['users', 'مجموعات صغيرة'],
        ['map-pin', 'حضوري · أونلاين · مدمج'],
    ];
@endphp
<section class="hero hero3">
    <div class="ov"></div>
    <div class="mosaic" aria-hidden="true">
        @foreach ($columns as $column)
            <div class="col">
                @foreach ([...$column, ...$column] as $photo)
                    <img src="{{ asset("assets/img/photos/{$photo}-s.webp") }}" alt="">
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="wrap hero-in">
        <span class="pill hp"><x-icon name="heart" /> تدريب طبي عملي، نظري وتطبيقي</span>
        <h1>مهارتك الطبية<br><span class="hl">تبدأ بخطوة</span></h1>
        <p class="sub">تعلّم، تدرّب، واحصل على شهادتك.</p>
        <p class="lead">دورات في الإسعاف والتمريض والمختبرات بإشراف مدرّبين مختصين، حضوريًا وأونلاين، مع تدريب عملي في مختبر المهارات.</p>
        <p class="ask">جاهز تبدأ؟ ابحث عن الدورة اللي بتناسبك.</p>

        <form class="hsearch" id="hsearch" role="search">
            <label for="hq"><x-icon name="search" /><input id="hq" type="search" placeholder="مثلاً: الإسعافات الأولية، سحب الدم، ECG" autocomplete="off"></label>
            <x-button variant="a" type="submit" icon="arrow-l">ابدأ الآن</x-button>
        </form>

        <div class="trust">
            @foreach ($trust as [$icon, $label])
                <span><x-icon :name="$icon" /> {{ $label }}</span>
            @endforeach
        </div>
    </div>
</section>
