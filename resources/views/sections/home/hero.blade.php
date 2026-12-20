{{-- الهيرو: أعمدة صور متحركة بالخلفية + العنوان + زرين + البحث، وآخره موجة --}}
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

        <div class="hero-cta">
            <a class="hbtn hbtn-p" href="{{ route('register') }}">سجّل الآن <x-icon name="arrow-l" /></a>
            <a class="hbtn hbtn-o" href="#courses">اكتشف الدورات</a>
        </div>

        <form class="hsearch" id="hsearch" role="search">
            <label for="hq"><x-icon name="search" /><input id="hq" type="search" placeholder="ابحث عن دورة: الإسعافات الأولية، سحب الدم، ECG" autocomplete="off"></label>
            <button class="hs-go" type="submit">ابحث</button>
        </form>
    </div>

    {{-- نهاية القسم: موجة بلون خلفية الصفحة --}}
    <svg class="hero-wave" viewBox="0 0 1440 160" preserveAspectRatio="none" aria-hidden="true"><path class="w2" d="M0 96C300 132 520 52 760 50 1010 48 1180 118 1440 88V160H0Z"/><path d="M0 122C340 150 520 62 720 60 920 58 1110 140 1440 114V160H0Z"/></svg>
</section>
