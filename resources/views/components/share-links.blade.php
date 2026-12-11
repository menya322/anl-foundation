{{-- Share links: WhatsApp, Facebook, X and copy link. Text labels (Heroicons has no brand icons). --}}
@props(['url', 'title'])

@php
    $u = urlencode($url);
    $t = urlencode($title);
    $links = [
        'WhatsApp' => "https://wa.me/?text={$t}%20{$u}",
        'Facebook' => "https://www.facebook.com/sharer/sharer.php?u={$u}",
        'X' => "https://x.com/intent/post?text={$t}&url={$u}",
    ];
@endphp

<div {{ $attributes->class('flex flex-wrap items-center gap-2') }}>
    <p class="mr-1 text-sm font-semibold">Share:</p>
    @foreach ($links as $network => $href)
        <a href="{{ $href }}" target="_blank" rel="noopener"
           class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-1.5 text-sm font-semibold text-ink transition-colors hover:border-brand-green hover:text-brand-green">
            {{ $network }}<span class="sr-only"> (opens in a new tab)</span>
            <x-heroicon-o-arrow-top-right-on-square class="size-3.5" aria-hidden="true" />
        </a>
    @endforeach
    <x-copy-button :value="$url" label="Copy link" class="px-3 py-1.5 text-sm" />
</div>
