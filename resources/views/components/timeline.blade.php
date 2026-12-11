{{--
    Timeline: vertical on mobile, horizontal from lg.
    $items = [['label' => 'June 2019' | null, 'title' => '…', 'text' => '…'], ...]
--}}
@props(['items' => [], 'ring' => 'ring-white'])   {{-- ring = section background, e.g. 'ring-cream' --}}

@php
    // Literal class names so Tailwind can see them.
    $cols = match (count($items)) { 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 5 => 'lg:grid-cols-5', default => 'lg:grid-cols-4' };
@endphp

<ol {{ $attributes->class("relative grid gap-10 lg:gap-8 {$cols}") }}>
    {{-- connecting line: vertical on mobile, horizontal on lg --}}
    <span class="absolute bottom-2 left-[0.6875rem] top-2 w-0.5 bg-line lg:inset-x-0 lg:bottom-auto lg:left-0 lg:top-[0.6875rem] lg:h-0.5 lg:w-auto" aria-hidden="true"></span>

    @foreach ($items as $i => $item)
        <li class="reveal relative pl-12 lg:pl-0 lg:pt-12" x-data x-intersect.once="$el.classList.add('is-visible')">
            <span class="absolute left-0 top-0 grid size-6 place-items-center rounded-full bg-brand-orange-dark ring-4 {{ $ring }}" aria-hidden="true">
                <span class="size-2 rounded-full bg-white"></span>
            </span>
            @if (! empty($item['label']))
                <p class="eyebrow mb-2">{{ $item['label'] }}</p>
            @endif
            <h3 class="text-xl">{{ $item['title'] }}</h3>
            <p class="mt-2 text-muted">{{ $item['text'] }}</p>
        </li>
    @endforeach
</ol>
