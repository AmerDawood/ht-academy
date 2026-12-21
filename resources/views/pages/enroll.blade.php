{{-- التسجيل في دورة: 3 خطوات (resources/js/pages/enroll.js) --}}
<x-layouts.app title="التسجيل في دورة" page="enroll" :course="$course['id'] ?? null">
    <x-page-hero title="التسجيل في دورة" text="ثلاث خطوات بسيطة، وبيتواصل معك فريق الأكاديمية لتأكيد مقعدك." :crumbs="[['label' => 'الدورات', 'url' => route('courses.index')], ['label' => 'التسجيل']]" />

    <section class="sec" style="padding-top:28px">
        <div class="wrap cd-lay">
            <div class="panel" style="padding:clamp(20px,3vw,34px)">
                <div class="steps-h"><div class="on"><i></i>الدورة والموعد</div><div><i></i>بياناتك</div><div><i></i>الدفع والمراجعة</div></div>

                <form id="eform" novalidate>
                    {{-- الخطوة 1: الدورة والموعد --}}
                    <div class="stp on">
                        <x-form.field for="ecourse" label="الدورة" icon="book" :error="false"><select id="ecourse"></select></x-form.field>
                        <div><span class="lbl">نمط الدراسة</span><div class="opts" id="emodes"></div></div>
                        <div><span class="lbl">الدفعة القادمة</span><div class="opts" id="ecoh"></div></div>
                        <div class="nav2"><span></span><x-button data-go="1" icon="arrow-l">التالي</x-button></div>
                    </div>

                    {{-- الخطوة 2: البيانات --}}
                    <div class="stp">
                        <div class="two" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:16px">
                            <x-form.field for="en" label="الاسم الكامل" icon="user"><input id="en" autocomplete="name" placeholder="الاسم الرباعي"></x-form.field>
                            <x-form.field for="ep" label="رقم الجوال"><x-form.phone-input id="ep" code-id="ecc" :codes="['+970', '+972']" /></x-form.field>
                            <x-form.field for="em" :label="auth()->check() ? 'البريد الإلكتروني' : 'البريد الإلكتروني (عليه بينعمل حسابك)'" icon="mail"><x-form.email-input id="em" /></x-form.field>
                            <x-form.field for="eq" label="المؤهل الحالي" :error="false"><x-form.select id="eq" :options="['طالب جامعي', 'دبلوم', 'بكالوريوس', 'ثانوية عامة', 'أخرى']" /></x-form.field>
                        </div>
                        <x-form.field for="enote" label="ملاحظات (اختياري)" :error="false"><textarea id="enote" placeholder="أي إشي بتحب نعرفه قبل الدورة"></textarea></x-form.field>
                        <div class="nav2"><x-button variant="o" data-go="0">السابق</x-button><x-button data-go="2" icon="arrow-l">التالي</x-button></div>
                    </div>

                    {{-- الخطوة 3: إشعار الدفع (إلزامي عشان ينقبل الطلب) والمراجعة --}}
                    <div class="stp">
                        <div class="review" id="erev"></div>
                        <div class="paybox">
                            <b><x-icon name="pay" />ادفع الرسوم وارفع الإشعار</b>
                            <p>{{ \App\Support\SiteContent::academy()['payment'] }}</p>
                            <label class="rdrop" for="ercpt"><input type="file" id="ercpt" name="receipt" accept="image/*,application/pdf"><x-icon name="upload" /><span><b>ارفع صورة إشعار الدفع</b><small>صورة أو PDF، حتى 10 ميغا</small></span></label>
                            <div class="err" id="ercpt-e"></div>
                        </div>
                        <x-form.agree id="eagree" prefix="قرأت وأوافق على" />
                        <div class="nav2"><x-button variant="o" data-go="1">السابق</x-button><x-button variant="a" type="submit" icon="send">أرسل طلب التسجيل</x-button></div>
                    </div>
                </form>

                <x-success-message id="edone" title="وصلنا طلب تسجيلك">
                    @guest عملنا لك حساب ببياناتك، وبننقلك هلأ على لوحتك تتابع طلبك وتعمل كلمة سر. @endguest
                    الإدارة بتراجع إشعار الدفع، وأول ما ينقبل طلبك بتفتحلك الدورة.
                    <x-slot:actions><x-button :href="route('dashboard')" id="edgo" style="margin-top:16px">ادخل لوحتك</x-button></x-slot:actions>
                </x-success-message>
            </div>

            <aside class="cd-side sum">
                <img id="s-img" alt="" style="width:100%;aspect-ratio:16/9;object-fit:cover">
                <div class="bd">
                    <small style="color:var(--muted)">ملخص التسجيل</small>
                    <h3 id="s-t" style="color:var(--brand);font-size:20px;margin:4px 0 10px"></h3>
                    <div id="s-rows"></div>
                    <p class="hint">الرسوم والمواعيد بيانات تجريبية.</p>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
