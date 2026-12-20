{{-- تواصل معنا (resources/js/pages/contact.js) --}}
@php($contact = config('academy.contact'))
<x-layouts.app title="تواصل معنا" page="contact" :fab="false">
    <x-page-hero title="تواصل معنا" text="عندك استفسار عن دورة أو التسجيل أو الشراكات؟ اكتب لنا ومنرد عليك خلال يوم عمل." :crumbs="[['label' => 'تواصل معنا']]" :photos="['07', '01', '04', '08']" />

    <section class="sec" style="padding-top:48px">
        <div class="wrap ct-lay">
            <div class="ccards">
                <x-contact-card icon="phone" label="الهاتف" :value="$contact['phone']" />
                <x-contact-card icon="wa" label="واتساب" :value="$contact['whatsapp']" />
                <x-contact-card icon="mail" label="البريد الإلكتروني" :value="$contact['email']" />
                <x-contact-card icon="clock" label="ساعات العمل" :value="$contact['hours']" :ltr="false" />
                <div class="map">
                    <svg viewBox="0 0 400 250" aria-hidden="true"><rect width="400" height="250" fill="currentColor" opacity=".03"/>
                        <g fill="none" stroke="currentColor" opacity=".14" stroke-width="10" stroke-linecap="round"><path d="M-10 70 410 40M-10 170 410 210M120-10 90 260M280-10 310 260"/></g>
                        <g fill="none" stroke="currentColor" opacity=".08" stroke-width="5"><path d="M-10 120 410 125M200-10 210 260M40 0 0 250M360 0 400 250"/></g>
                        <path d="M0 230 C120 200 260 240 400 210 V250 H0Z" fill="#19c6c9" opacity=".25"/></svg>
                    <div class="pin"><span>مقر الأكاديمية · غزة</span><i></i></div>
                </div>
                <p class="hint">بيانات التواصل والعنوان تجريبية وتُستبدل بالفعلية.</p>
            </div>

            <div class="panel" style="padding:clamp(20px,3vw,34px)">
                <h2 style="font-size:26px;color:var(--brand)">أرسل رسالة</h2>
                <p style="color:var(--muted);margin:4px 0 22px">الحقول المعلّمة بنجمة مطلوبة.</p>

                <form class="form" id="cform" novalidate>
                    <div class="two">
                        <x-form.field for="cn" label="الاسم الكامل *" icon="user"><input id="cn" autocomplete="name" placeholder="اسمك الكامل"></x-form.field>
                        <x-form.field for="cp" label="رقم الجوال *"><input id="cp" type="tel" inputmode="tel" autocomplete="tel" placeholder="059 000 0000" dir="ltr" style="text-align:right"></x-form.field>
                    </div>
                    <div class="two">
                        <x-form.field for="cm" label="البريد الإلكتروني" icon="mail"><x-form.email-input id="cm" /></x-form.field>
                        <x-form.field for="cs" label="الموضوع" :error="false"><x-form.select id="cs" :options="['استفسار عن دورة', 'التسجيل والدفع', 'الشهادات والتحقق', 'الشراكات والتدريب المؤسسي', 'أخرى']" /></x-form.field>
                    </div>
                    <x-form.field for="cx" label="الرسالة *"><textarea id="cx" placeholder="اكتب رسالتك هنا"></textarea></x-form.field>
                    <x-button type="submit" icon="send" style="min-height:54px">إرسال الرسالة</x-button>
                    <p class="hint">هذه نسخة تجريبية من الموقع، والرسائل لا تُرسل فعليًا بعد.</p>
                </form>

                <x-success-message id="cdone" title="تم تجهيز رسالتك">
                    في النسخة النهائية بتوصل الرسالة لفريق الأكاديمية ومنرد عليك خلال يوم عمل. هذه النسخة تجريبية ولم تُرسل الرسالة.
                    <x-slot:actions><x-button variant="o" id="cagain" style="margin-top:16px">رسالة جديدة</x-button></x-slot:actions>
                </x-success-message>
            </div>
        </div>
    </section>
</x-layouts.app>
