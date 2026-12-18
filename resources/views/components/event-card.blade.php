@props(['event'])

@php
    $time = $event->starts_at->format('g:i A').($event->ends_at ? ' – '.$event->ends_at->format('g:i A') : '');
@endphp

<x-card as="article" {{ $attributes->class('group relative flex flex-col overflow-hidden transition-colors hover:border-brand-green') }}>
    <div class="relative">
        @if ($event->image)
            <x-img :src="$event->image" alt="" sizes="(min-width: 1024px) 400px, (min-width: 768px) 50vw, 100vw"
                   class="aspect-[16/10] w-full object-cover" />
        @else
            <div class="aspect-[16/10] w-full bg-sand" aria-hidden="true"></div>
        @endif

        {{-- Date badge: a solid panel, so no overlay on the photo is needed --}}
        <time datetime="{{ $event->starts_at->toIso8601String() }}"
              class="absolute left-4 top-4 flex w-16 flex-col items-center rounded-lg bg-white py-2 text-center shadow-card">
            <span class="font-serif text-3xl leading-none text-ink">{{ $event->starts_at->format('j') }}</span>
            <span class="eyebrow mt-1 tracking-[.15em]">{{ $event->starts_at->format('M') }}</span>
        </time>
    </div>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-xl">{{ $event->title }}</h3>
        <ul class="mt-4 space-y-2 text-sm text-muted">
            @if ($event->venue_label)
                <li class="flex items-start gap-2">
                    <x-heroicon-o-map-pin class="mt-0.5 size-4 shrink-0 text-brand-orange-dark" aria-hidden="true" />
                    <span><span class="sr-only">Venue: </span>{{ $event->venue_label }}</span>
                </li>
            @endif
            <li class="flex items-start gap-2">
                <x-heroicon-o-clock class="mt-0.5 size-4 shrink-0 text-brand-orange-dark" aria-hidden="true" />
                <span><span class="sr-only">Time: </span>{{ $event->starts_at->format('D j M Y') }}, {{ $time }}</span>
            </li>
        </ul>
        <a href="{{ route('events.show', $event->slug) }}"
           class="mt-auto pt-5 font-semibold text-brand-green after:absolute after:inset-0 group-hover:underline">
            Details <span aria-hidden="true">→</span><span class="sr-only">: {{ $event->title }}</span>
        </a>
    </div>
</x-card>
