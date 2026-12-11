@props([
    'href' => null,
    'variant' => 'primary',   // primary | donate | white
    'size' => 'md',           // sm | md | lg
    'icon' => null,           // Heroicons outline only, e.g. 'o-heart' (before the label)
    'iconRight' => null,      // e.g. 'o-play-circle' (after the label)
    'pill' => false,
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-brand-green text-white hover:bg-brand-green-dark',
        'donate' => 'bg-brand-orange-dark text-white hover:bg-brand-green-dark',
        'white' => 'bg-white text-ink border border-line hover:border-brand-green hover:text-brand-green',
    ];
    $sizes = [
        'sm' => 'px-3.5 py-2 text-sm gap-1.5',
        'md' => 'px-5 py-3 text-[0.9375rem] gap-2',
        'lg' => 'px-7 py-3.5 text-base gap-2.5',
    ];
    $classes = 'inline-flex items-center justify-center font-semibold leading-none transition-colors duration-200 '
        .($pill ? 'rounded-full ' : 'rounded-lg ')
        .($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @else type="{{ $type }}" @endif {{ $attributes->class($classes) }}>
    @if ($icon)<x-dynamic-component :component="'heroicon-'.$icon" class="size-[1.1em] shrink-0" aria-hidden="true" />@endif
    <span>{{ $slot }}</span>
    @if ($iconRight)<x-dynamic-component :component="'heroicon-'.$iconRight" class="size-[1.2em] shrink-0" aria-hidden="true" />@endif
</{{ $tag }}>
