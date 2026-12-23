{{-- آراء المتدرّبين (فاضية لحد ما تخلص أول دفعة) --}}
<x-panel-block :title="__('آراء المتدرّبين')" class="rev">
    <div class="big">
        <b>0.0</b>
        <div class="stars off">@for ($i = 0; $i < 5; $i++)<x-icon name="star" />@endfor</div>
        <small style="color:var(--muted)">{{ __('لا توجد تقييمات بعد') }}</small>
    </div>
    <div>
        <div class="rows">
            @for ($star = 5; $star >= 1; $star--)
                <div><span class="en">{{ $star }} ★</span><div class="bar"><i style="width:0"></i></div><span class="en">0%</span></div>
            @endfor
        </div>
        <p style="color:var(--muted);font-size:14px;margin-top:14px">{{ __('تظهر تقييمات المتدرّبين هنا بعد إتمام الدفعة الأولى، ويقدر كل متدرّب أنهى الدورة يضيف تقييمه من لوحته.') }}</p>
    </div>
</x-panel-block>
