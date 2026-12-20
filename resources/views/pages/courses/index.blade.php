{{-- كل الدورات: البحث والفلاتر والترتيب (resources/js/pages/courses.js) --}}
<x-layouts.app title="كل الدورات" page="courses">
    <x-page-hero title="كل الدورات" text="ابحث وفلتر حسب التخصص ونمط الدراسة والمستوى، واختر الدورة اللي بتناسبك." :crumbs="[['label' => 'الدورات']]" :photos="['02', '05', '10', '03']" />

    <section class="sec" style="padding-top:44px">
        <div class="wrap cat-lay">
            <aside class="filters" aria-label="الفلاتر">
                <h3>الفلاتر <span style="display:flex;gap:4px"><button class="freset">مسح الكل</button><button id="fclose" class="fbtn" aria-label="إغلاق"><x-icon name="x" /></button></span></h3>
                <div class="fg"><label class="field" for="fq"><x-icon name="search" /><input id="fq" type="search" placeholder="ابحث باسم الدورة"></label></div>
                <div id="fgroups"></div>
            </aside>

            <div>
                <div class="bar2">
                    <span><b id="count">0</b> دورة متاحة</span>
                    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                        <button class="btn btn-o fbtn" id="fopen" style="min-height:46px"><x-icon name="filter" /> الفلاتر <span id="fcount"></span></button>
                        <label class="sr" for="fsort">ترتيب حسب</label>
                        <select id="fsort" class="sel">
                            <option value="pop">الأكثر طلبًا</option>
                            <option value="low">السعر: من الأقل</option>
                            <option value="high">السعر: من الأعلى</option>
                            <option value="short">المدة: الأقصر أولاً</option>
                        </select>
                    </div>
                </div>
                <div class="active" id="active"></div>
                <div class="grid" id="cgrid"></div>
                <div class="empty" id="cempty" hidden>
                    <x-icon name="search" />
                    <p><b>ما في دورات بتطابق اختيارك.</b></p>
                    <p>جرّب تشيل بعض الفلاتر.</p>
                    <x-button variant="o" class="freset" style="margin-top:14px">مسح الفلاتر</x-button>
                </div>
                <p class="sample">الدورات والأسعار والمدد المعروضة بيانات تجريبية للعرض.</p>
            </div>
        </div>
    </section>
</x-layouts.app>
