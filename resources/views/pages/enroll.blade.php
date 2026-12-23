{{-- التسجيل في دورة: 3 خطوات (resources/js/pages/enroll.js) --}}
<x-layouts.app :title="__('التسجيل في دورة')" page="enroll" :course="$course['id'] ?? null">
    <x-page-hero :title="__('التسجيل في دورة')" :text="__('ثلاث خطوات بسيطة، وبيتواصل معك فريق الأكاديمية لتأكيد مقعدك.')" :crumbs="[['label' => __('الدورات'), 'url' => route('courses.index')], ['label' => __('التسجيل')]]" />

    <section class="sec" style="padding-top:28px">
        <div class="wrap cd-lay">
            <div class="panel" style="padding:clamp(20px,3vw,34px)">
                {{-- الخطوات زي التابات: بتنتقل بينها بالضغط (لقدّام بس بعد ما تكمّل الخطوة اللي قبلها) --}}
                <div class="steps-h" role="tablist" aria-label="{{ __('خطوات التسجيل') }}">
                    @foreach ([__('الدورة والموعد'), __('بياناتك'), __('الدفع والمراجعة')] as $i => $label)
                        <button type="button" role="tab" data-go="{{ $i }}" @class(['on' => $i === 0]) aria-selected="{{ $i === 0 ? 'true' : 'false' }}"><i class="en">{{ $i + 1 }}</i><span>{{ $label }}</span></button>
                    @endforeach
                </div>

                <form id="eform" novalidate>
                    {{-- الخطوة 1: الدورة والموعد --}}
                    <div class="stp on">
                        <x-form.field for="ecourse" :label="__('الدورة')" icon="book" :error="false"><select id="ecourse"></select></x-form.field>
                        {{-- لو الطالب قدّم على هالدورة من قبل: حالة طلبه بدل ما يكمّل ويقدّم مرة ثانية --}}
                        <div class="mine-box" id="emine" hidden></div>
                        <div><span class="lbl">{{ __('نمط الدراسة') }}</span><div class="opts" id="emodes"></div></div>
                        <div><span class="lbl">{{ __('الدفعة القادمة') }}</span><div class="opts" id="ecoh"></div></div>
                        <div class="nav2"><span></span><x-button data-go="1" icon="arrow-l">{{ __('التالي') }}</x-button></div>
                    </div>

                    {{-- الخطوة 2: البيانات --}}
                    <div class="stp">
                        <div class="two">
                            <x-form.field for="en" :label="__('الاسم الكامل')" icon="user"><input id="en" autocomplete="name" placeholder="{{ __('الاسم الرباعي') }}"></x-form.field>
                            <x-form.field for="ep" :label="__('رقم الجوال')"><x-form.phone-input id="ep" /></x-form.field>
                            <x-form.field for="em" :label="auth()->check() ? __('البريد الإلكتروني') : __('البريد الإلكتروني (عليه بينعمل حسابك)')" icon="mail"><x-form.email-input id="em" /></x-form.field>
                            <x-form.field for="eq" :label="__('المؤهل الحالي')" :error="false"><x-form.select id="eq" :options="[__('طالب جامعي'), __('دبلوم'), __('بكالوريوس'), __('ثانوية عامة'), __('أخرى')]" /></x-form.field>
                        </div>
                        <x-form.field for="enote" :label="__('ملاحظات (اختياري)')" :error="false"><textarea id="enote" placeholder="{{ __('أي إشي بتحب نعرفه قبل الدورة') }}"></textarea></x-form.field>
                        <div class="nav2"><x-button variant="o" data-go="0">{{ __('السابق') }}</x-button><x-button data-go="2" icon="arrow-l">{{ __('التالي') }}</x-button></div>
                    </div>

                    {{-- الخطوة 3: إشعار الدفع (إلزامي عشان ينقبل الطلب) والمراجعة --}}
                    <div class="stp">
                        <div class="review" id="erev"></div>
                        <div class="paybox">
                            <b><x-icon name="pay" />{{ __('ادفع الرسوم وارفع الإشعار') }}</b>
                            <p>{{ \App\Support\Lang::t(\App\Support\SiteContent::academy()['payment']) }}</p>
                            <input type="file" id="ercpt" name="receipt" accept="image/*,application/pdf" data-up data-up-max="10" data-up-hint="{{ __('صورة إشعار الدفع أو PDF، حتى 10 ميغا') }}">
                            <div class="err" id="ercpt-e"></div>
                        </div>
                        <x-form.agree id="eagree" :prefix="__('قرأت وأوافق على')" />
                        <div class="nav2"><x-button variant="o" data-go="1">{{ __('السابق') }}</x-button><x-button variant="a" type="submit" icon="send">{{ __('أرسل طلب التسجيل') }}</x-button></div>
                    </div>
                </form>

                <x-success-message id="edone" :title="__('وصلنا طلب تسجيلك')">
                    @guest {{ __('عملنا لك حساب ببياناتك، وبننقلك هلأ على لوحتك تتابع طلبك وتعمل كلمة سر.') }} @endguest
                    {{ __('الإدارة بتراجع إشعار الدفع، وأول ما ينقبل طلبك بتفتحلك الدورة.') }}
                    <x-slot:actions><x-button :href="route('dashboard')" id="edgo" style="margin-top:16px">{{ __('ادخل لوحتك') }}</x-button></x-slot:actions>
                </x-success-message>
            </div>

            <aside class="cd-side sum">
                <img id="s-img" alt="">
                <div class="bd">
                    <small class="s-lbl">{{ __('ملخص التسجيل') }}</small>
                    <h3 id="s-t"></h3>
                    <p class="s-meta" id="s-meta"></p>
                    <div id="s-rows"></div>
                    <p class="hint">{{ __('الرسوم والمواعيد بيانات تجريبية.') }}</p>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
