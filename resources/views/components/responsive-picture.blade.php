@props([
    'sources',
    'alt',
    'sizes' => '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw',
    'loading' => 'lazy',
    'decoding' => 'async',
    'fetchpriority' => null,
    'imgClass' => '',
])

<picture {{ $attributes }}>
    @if(!empty($sources['avif_srcset']))
        <source type="image/avif" srcset="{{ $sources['avif_srcset'] }}" sizes="{{ $sizes }}">
    @endif
    @if(!empty($sources['webp_srcset']))
        <source type="image/webp" srcset="{{ $sources['webp_srcset'] }}" sizes="{{ $sizes }}">
    @endif
    <img
        src="{{ $sources['fallback'] }}"
        @if(!empty($sources['srcset'])) srcset="{{ $sources['srcset'] }}" sizes="{{ $sizes }}" @endif
        @if(!empty($sources['width'])) width="{{ $sources['width'] }}" @endif
        @if(!empty($sources['height'])) height="{{ $sources['height'] }}" @endif
        alt="{{ $alt }}"
        loading="{{ $loading }}"
        decoding="{{ $decoding }}"
        @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
        class="{{ $imgClass }}"
    >
</picture>
