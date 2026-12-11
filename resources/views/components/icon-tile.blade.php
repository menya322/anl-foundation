{{-- Orange outline Heroicon inside a sand circle (tone="white" on sand backgrounds). --}}
@props(['icon', 'size' => 'md', 'tone' => 'sand'])

@php
    [$box, $glyph] = match ($size) {
        'sm' => ['size-10', 'size-5'],
        'lg' => ['size-16', 'size-8'],
        default => ['size-14', 'size-7'],
    };
    $bg = $tone === 'white' ? 'bg-white' : 'bg-sand';
@endphp

<span {{ $attributes->class("grid {$box} {$bg} shrink-0 place-items-center rounded-full text-brand-orange-dark") }} aria-hidden="true">
    <x-dynamic-component :component="'heroicon-o-'.$icon" class="{{ $glyph }}" />
</span>
