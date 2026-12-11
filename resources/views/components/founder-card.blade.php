{{--
    Founder card. Photo and quote are optional: a sand placeholder shows until a confirmed photo is set,
    and the quote block is hidden while it is empty or a "[TODO" placeholder.
--}}
@props(['name', 'role', 'photo' => null, 'quote' => null])

@php
    $quote = (is_string($quote) && ! str_starts_with($quote, '[TODO')) ? $quote : null;
@endphp

<x-card as="article" {{ $attributes->class('grid overflow-hidden md:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]') }}>
    @if ($photo)
        <x-img :src="$photo" :alt="$name.', '.$role" sizes="(min-width: 768px) 40vw, 100vw"
               class="aspect-[4/5] w-full object-cover md:aspect-auto md:h-full" />
    @else
        <div class="relative grid aspect-[2/1] place-items-center overflow-hidden bg-sand md:aspect-auto md:min-h-full" aria-hidden="true">
            <div class="dot-pattern absolute inset-0"></div>
            <span class="relative grid size-24 place-items-center rounded-full bg-white text-brand-orange-dark">
                <x-heroicon-o-user class="size-12" />
            </span>
        </div>
    @endif

    <div class="p-7 sm:p-10">
        <x-eyebrow>Our founder</x-eyebrow>
        <h3 class="mt-3 text-3xl">{{ $name }}</h3>
        <p class="mt-1 font-medium text-muted">{{ $role }}</p>
        <div class="mt-5 space-y-4">{{ $slot }}</div>

        @if ($quote)
            <blockquote class="mt-7 border-l-4 border-brand-orange-dark pl-5 font-serif text-xl leading-snug">
                <p>“{{ $quote }}”</p>
            </blockquote>
        @endif
    </div>
</x-card>
