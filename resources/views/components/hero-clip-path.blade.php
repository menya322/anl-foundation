{{--
    Defines <clipPath id="{{ $id }}"> in objectBoundingBox units for the hero photo.
    Uses the Uganda outline when public/images/uganda-outline.svg exists, otherwise an organic blob.
--}}
@props(['id' => 'hero-shape'])

@php
    $paths = [];
    $transform = null;
    $uganda = public_path('images/uganda-outline.svg');

    if (is_file($uganda)) {
        $svg = file_get_contents($uganda);
        preg_match_all('/<path[^>]*\sd="([^"]+)"/i', $svg, $m);
        $paths = $m[1] ?? [];

        if (preg_match('/viewBox="\s*([-\d.]+)[\s,]+([-\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)\s*"/i', $svg, $vb) && $vb[3] > 0 && $vb[4] > 0) {
            $transform = sprintf('scale(%F %F) translate(%F %F)', 1 / $vb[3], 1 / $vb[4], -$vb[1], -$vb[2]);
        } else {
            $paths = []; // no usable viewBox: fall back to the blob
        }
    }
@endphp

<svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
    <defs>
        <clipPath id="{{ $id }}" clipPathUnits="objectBoundingBox">
            @if ($paths)
                <g transform="{{ $transform }}">
                    @foreach ($paths as $d)
                        <path d="{{ $d }}" />
                    @endforeach
                </g>
            @else
                <path d="M0.52,0.02 C0.75,0.01 0.95,0.16 0.985,0.41 C1.02,0.64 0.9,0.87 0.67,0.96 C0.46,1.03 0.22,0.97 0.09,0.79 C-0.03,0.61 -0.01,0.34 0.13,0.18 C0.24,0.07 0.37,0.025 0.52,0.02 Z" />
            @endif
        </clipPath>
    </defs>
</svg>
