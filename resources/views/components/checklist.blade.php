@props(['items' => []])

<ul {{ $attributes->class('space-y-3') }}>
    @foreach ($items as $item)
        <li class="flex gap-3">
            <x-heroicon-o-check-circle class="mt-0.5 size-6 shrink-0 text-brand-orange-dark" aria-hidden="true" />
            <span>{{ $item }}</span>
        </li>
    @endforeach
</ul>
