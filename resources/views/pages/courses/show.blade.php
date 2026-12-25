{{--
    تفاصيل الدورة. المحتوى بيتعبى من بيانات الدورة في config/courses.php
    عبر resources/js/pages/course.js (العناصر اللي إلها id="c-...").
--}}
<x-layouts.app :title="$course['t']" page="course" :course="$course['id']" :description="$course['d']">
    <section class="sec cd-sec">
        <div class="wrap">
            <x-breadcrumbs :items="[['label' => __('الدورات'), 'url' => route('courses.index')], ['label' => $course['t'], 'id' => 'c-crumb']]" />
        </div>
        <div class="wrap cd-lay cd-lay2">
            {{-- العنوان والتفاصيل: بالعمود الكبير، والكارد (الصورة والسعر) جنبهم من فوق --}}
            <div class="cd-top ph-plain">
                <span class="cat" id="c-cat"></span>
                <h1 id="c-title">{{ $course['t'] }}</h1>
                <span class="en" id="c-en" style="font-weight:600">{{ $course['en'] }}</span>
                <p id="c-desc" style="margin-top:14px">{{ $course['d'] }}</p>
                <div class="mpills" id="c-pills"></div>
                <div class="ins"><span class="av"><x-icon name="user" /></span><div><small>{{ __('المدرّب') }}</small><b>{{ __('اسم المدرّب المختص') }}</b></div></div>
            </div>

            <div class="cd-main">
                <x-panel-block :title="__('ماذا ستتعلم')"><ul class="learn" id="c-learn"></ul></x-panel-block>

                <x-panel-block :title="__('قبل أن تبدأ')">
                    <h3 style="font-size:16px;color:var(--brand)">{{ __('المتطلبات') }}</h3>
                    <p id="c-req" style="color:var(--muted);margin:6px 0 18px"></p>
                    <h3 style="font-size:16px;color:var(--brand);margin-bottom:10px">{{ __('لمن هذه الدورة') }}</h3>
                    <div class="chips" id="c-who"></div>
                </x-panel-block>

                <x-panel-block :title="__('محتوى الدورة')" :panel="false">
                    <x-slot:title-aside> <small id="c-sum"></small></x-slot:title-aside>
                    <div id="c-mods"></div>
                </x-panel-block>

                {{-- التدريب العملي: بس للدورات الحضورية والمدمجة، والإلكترونية ما إلها هالقسم --}}
                <div id="c-pract" @if (! empty($course['online'])) hidden @endif>
                    <x-panel-block :title="__('التدريب العملي')" class="pract">
                        <p id="c-ptext" style="color:var(--muted);font-size:16.5px"></p>
                        <img id="c-pimg" alt="" loading="lazy">
                    </x-panel-block>
                </div>

                <x-panel-block :panel="false">
                    <div class="certblk">
                        <div>
                            <h2 style="font-size:28px;color:var(--brand)">{{ __('احصل على شهادة موثّقة') }}</h2>
                            <p style="color:var(--muted);margin-top:10px">{{ __('أكمل الحضور المطلوب واجتز التقييم النظري والعملي لتحصل على شهادة باسمك برمز تحقق إلكتروني، تقدر تضيفها لسيرتك الذاتية وتشاركها مع صاحب العمل.') }}</p>
                        </div>
                        <div>
                            <x-certificate :course="$course['t']" course-id="c-cert" />
                            <p style="text-align:center;font-size:13px;color:var(--muted);margin-top:8px">{{ __('نموذج شهادة') }}</p>
                        </div>
                    </div>
                </x-panel-block>

                <x-panel-block :title="__('المدرّب')" style="display:flex;gap:16px;align-items:center">
                    <span style="width:70px;height:70px;border-radius:50%;background:var(--chip);color:var(--accent);display:grid;place-items:center;flex:none"><x-icon name="steth" /></span>
                    <div><b style="color:var(--brand);font-size:18px">{{ __('اسم المدرّب المختص') }}</b><p style="color:var(--muted);font-size:14.5px;margin-top:4px">{{ __('تُضاف هنا نبذة المدرّب ومؤهلاته وسنوات خبرته بعد اعتمادها.') }}</p></div>
                </x-panel-block>

                @include('sections.course.reviews')
            </div>

            @include('sections.course.sidebar')
        </div>

        <div class="wrap" style="margin-top:30px">
            <div class="head"><h2 style="font-size:32px">{{ __('دورات قد تهمك') }}</h2></div>
            <div class="grid" id="c-related"></div>
        </div>
    </section>
</x-layouts.app>
