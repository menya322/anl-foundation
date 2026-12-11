{{-- A stat that counts up once when visible. The final number is in the HTML, so it shows without JS or with reduced motion. --}}
@props(['value', 'suffix' => '', 'label', 'icon' => null])

<div {{ $attributes->class('flex items-center gap-4') }}>
    @if ($icon)
        <x-icon-tile :icon="$icon" size="md" tone="white" />
    @endif
    <div>
        <p class="font-serif text-4xl leading-none text-ink">
            <span aria-hidden="true" x-data="countUp({{ (int) $value }})" x-intersect.once="run()" x-text="formatted">{{ number_format($value) }}</span>{{ $suffix }}
            <span class="sr-only">{{ number_format($value) }}{{ $suffix }}</span>
        </p>
        <p class="mt-2 text-sm font-medium text-ink">{{ $label }}</p>
    </div>
</div>
