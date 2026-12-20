{{--
    صفحة نص قانوني (الشروط، الخصوصية): رأس الصفحة + فهرس جانبي + المحتوى.
    toc: ['id' => 'العنوان', ...] بنفس ترتيب أقسام <section id="..."> في الـ slot
--}}
@props(['title', 'text', 'updated', 'toc' => []])
<x-page-hero :title="$title" :text="$text" :crumbs="[['label' => $title]]" :photos="['06', '09', '01', '05']">
    <div class="meta-row">
        <span class="pill d" style="background:rgba(255,255,255,.18)"><x-icon name="calendar" /> آخر تحديث: {{ $updated }}</span>
        <span class="pill d" style="background:rgba(255,255,255,.18)"><x-icon name="doc" /> {{ count($toc) }} بنود</span>
    </div>
</x-page-hero>

<section class="sec" style="padding-top:48px">
    <div class="wrap doc-lay">
        <nav class="toc" aria-label="محتويات الصفحة">
            <h4>المحتويات</h4>
            <ol>
                @foreach ($toc as $id => $label)
                    <li><a href="#{{ $id }}">{{ $label }}</a></li>
                @endforeach
            </ol>
        </nav>
        <article class="doc">
            <div class="note"><x-icon name="info" /><span>هذا نص أولي مقترح مكتوب لهذه النسخة التجريبية من الموقع، ويحتاج مراجعة قانونية واعتمادًا من إدارة الأكاديمية قبل النشر الرسمي.</span></div>
            {{ $slot }}
        </article>
    </div>
</section>
