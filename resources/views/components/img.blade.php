{{--
    Responsive photo. $src is a public path such as "images/hero/x.jpg" or an absolute URL
    (e.g. a Storage upload from image_url). Uses the WebP variants from `php artisan images:variants`
    when they exist; always sets width/height.
--}}
@props([
    'src',
    'alt' => '',
    'sizes' => '100vw',
    'eager' => false,
])

@php
    static $dims = [];

    $isUrl = str_starts_with($src, 'http://') || str_starts_with($src, 'https://');
    $path = $isUrl ? null : public_path($src);

    $dims[$src] ??= ($path && @getimagesize($path)) ?: [1200, 800];
    [$w, $h] = $dims[$src];

    $srcset = $isUrl ? '' : collect(\App\Console\Commands\MakeImageVariants::WIDTHS)
        ->map(fn ($width) => [$width, preg_replace('/\.(jpe?g|png)$/i', "-{$width}.webp", $src)])
        ->filter(fn ($v) => file_exists(public_path($v[1])))
        ->map(fn ($v) => asset($v[1])." {$v[0]}w")
        ->implode(', ');
@endphp

<picture class="contents">
    @if ($srcset)
        <source type="image/webp" srcset="{{ $srcset }}" sizes="{{ $sizes }}">
    @endif
    <img src="{{ $isUrl ? $src : asset($src) }}" alt="{{ $alt }}" width="{{ $w }}" height="{{ $h }}"
         @if ($eager) loading="eager" fetchpriority="high" @else loading="lazy" decoding="async" @endif
         {{ $attributes }}>
</picture>
