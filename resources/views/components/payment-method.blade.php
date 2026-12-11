{{--
    Payment details for one method from config('anl.payments'): mtn | airtel | bank.
    Unknown ([TODO]) values are hidden; numbers get a copy button.
    Used on Donate cards, the campaign "How to give" box and the pledge thank-you panel.
--}}
@props(['method', 'compact' => false])

@php
    $p = config("anl.payments.{$method}", []);
    $known = fn ($v) => is_string($v) && $v !== '' && ! str_starts_with($v, '[TODO');

    [$title, $icon, $rows] = match ($method) {
        'bank' => ['Bank transfer', 'building-library', [
            ['Bank', $p['bank'] ?? null, false],
            ['Account name', $p['account_name'] ?? null, false],
            ['Account number', $p['account_number'] ?? null, true],
            ['Branch', $p['branch'] ?? null, false],
            ['SWIFT', $p['swift'] ?? null, true],
        ]],
        default => [$p['label'] ?? ucfirst($method), 'device-phone-mobile', [
            ['Number', $p['number'] ?? null, true],
            ['Name', $p['name'] ?? null, false],
        ]],
    };
    $rows = array_values(array_filter($rows, fn ($r) => $known($r[1])));
@endphp

<div {{ $attributes }}>
    <div class="flex items-center gap-3">
        <x-icon-tile :icon="$icon" :size="$compact ? 'sm' : 'md'" />
        <h3 @class(['text-lg' => $compact, 'text-xl' => ! $compact])>{{ $title }}</h3>
    </div>

    @if ($rows)
        <dl class="mt-4 space-y-2.5 text-[0.9375rem]">
            @foreach ($rows as [$label, $value, $copy])
                <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                    <dt class="text-muted">{{ $label }}</dt>
                    <dd class="flex items-center gap-2 font-semibold">
                        <span class="break-all">{{ $value }}</span>
                        @if ($copy)<x-copy-button :value="$value" :label="'Copy'" aria-label="Copy {{ strtolower($label) }}" />@endif
                    </dd>
                </div>
            @endforeach
        </dl>
    @else
        <p class="mt-4 text-[0.9375rem] text-muted">Details coming soon.</p>
    @endif
</div>
