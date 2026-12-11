{{-- White rounded card with the single card shadow. Fades up once when scrolled into view. --}}
@props(['reveal' => true, 'as' => 'div'])

<{{ $as }} {{ $attributes->class(['rounded-2xl border border-line bg-white shadow-card', 'reveal' => $reveal]) }}
    @if ($reveal) x-data x-intersect.once="$el.classList.add('is-visible')" @endif>
    {{ $slot }}
</{{ $as }}>
