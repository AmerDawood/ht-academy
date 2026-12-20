{{-- صور مائلة على الجنب الفاضي من رأس الصفحة. photos: أرقام الصور في public/assets/img/photos أو صور مرفوعة (uploads/...) --}}
@props(['photos' => ['03', '10', '05', '07']])
@php($cols = array_chunk($photos, (int) ceil(count($photos) / 2)))
<div class="ph-art" aria-hidden="true">
    @foreach ($cols as $col)
        <div class="c">
            @foreach ($col as $photo)
                <img src="{{ \App\Support\SiteContent::image($photo) }}" alt="">
            @endforeach
        </div>
    @endforeach
</div>
