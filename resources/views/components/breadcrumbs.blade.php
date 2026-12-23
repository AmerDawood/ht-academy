{{-- مسار التنقل. items: [['label' => ..., 'url' => ...], ...] وآخر عنصر بدون رابط --}}
@props(['items' => []])
<nav class="crumbs" aria-label="{{ __('مسار التنقل') }}">
    <a href="{{ route('home') }}">{{ __('الرئيسية') }}</a>
    @foreach ($items as $item)
        <span>/</span>
        @if (! empty($item['url']))
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span @if (isset($item['id'])) id="{{ $item['id'] }}" @endif>{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
