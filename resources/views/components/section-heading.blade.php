{{-- Eyebrow + heading (+ optional sub). " / " in the title marks a line break on larger screens. --}}
@props([
    'eyebrow' => null,
    'title',
    'sub' => null,
    'align' => 'left',   // left | center
    'id' => null,
    'level' => 'h2',
])

<div {{ $attributes->class(['reveal', 'mx-auto max-w-2xl text-center' => $align === 'center']) }}
     x-data x-intersect.once="$el.classList.add('is-visible')">
    @if ($eyebrow)
        <x-eyebrow>{{ $eyebrow }}</x-eyebrow>
    @endif
    <{{ $level }} @if ($id) id="{{ $id }}" @endif @class(['mt-3' => $eyebrow])>
        @foreach (explode(' / ', $title) as $line)
            {{ $line }}@if (! $loop->last)<br class="hidden sm:block"> @endif
        @endforeach
    </{{ $level }}>
    @if ($sub)
        <p class="mt-4 text-muted">{{ $sub }}</p>
    @endif
</div>
