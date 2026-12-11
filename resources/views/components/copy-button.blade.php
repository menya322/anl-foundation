{{-- Copies $value to the clipboard (Alpine) and announces it. --}}
@props(['value', 'label' => 'Copy'])

<button type="button"
        x-data="{ copied: false }"
        @click="navigator.clipboard.writeText(@js($value)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
        {{ $attributes->class('inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-2.5 py-1.5 text-xs font-semibold text-brand-green transition-colors hover:border-brand-green') }}>
    <x-heroicon-o-clipboard-document x-show="!copied" class="size-4" aria-hidden="true" />
    <x-heroicon-o-check x-show="copied" x-cloak class="size-4" aria-hidden="true" />
    <span x-text="copied ? 'Copied' : @js($label)">{{ $label }}</span>
    <span class="sr-only" aria-live="polite" x-text="copied ? 'Copied to clipboard' : ''"></span>
</button>
