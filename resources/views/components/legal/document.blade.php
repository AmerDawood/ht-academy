{{--
    صفحة نص قانوني (الشروط، الخصوصية): رأس الصفحة + فهرس جانبي + المحتوى.
    toc: ['id' => 'العنوان', ...] بنفس ترتيب أقسام <section id="..."> في الـ slot
--}}
@props(['title', 'text', 'updated', 'toc' => []])
<x-page-hero :title="$title" :text="$text" :crumbs="[['label' => $title]]">
    <div class="meta-row">
        <span class="pill d"><x-icon name="calendar" /> {{ __('آخر تحديث:') }} {{ $updated }}</span>
        <span class="pill d"><x-icon name="doc" /> {{ count($toc) }} {{ __('بنود') }}</span>
    </div>
</x-page-hero>

<section class="sec" style="padding-top:28px">
    <div class="wrap doc-lay">
        <nav class="toc" aria-label="{{ __('محتويات الصفحة') }}">
            <h4>{{ __('المحتويات') }}</h4>
            <ol>
                @foreach ($toc as $id => $label)
                    <li><a href="#{{ $id }}">{{ $label }}</a></li>
                @endforeach
            </ol>
        </nav>
        <article class="doc">
            <div class="note"><x-icon name="info" /><span>{{ __('هذا نص أولي مقترح مكتوب لهذه النسخة التجريبية من الموقع، ويحتاج مراجعة قانونية واعتمادًا من إدارة الأكاديمية قبل النشر الرسمي.') }}</span></div>
            {{ $slot }}
        </article>
    </div>
</section>
