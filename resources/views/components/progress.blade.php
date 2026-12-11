{{-- Flat orange progress bar (no gradient). --}}
@props(['percent', 'label' => 'Funding progress'])

@php $percent = max(0, min(100, (int) $percent)); @endphp

<div {{ $attributes->class('h-2 w-full overflow-hidden rounded-full bg-sand') }}
     role="progressbar" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percent }}">
    <div class="h-full rounded-full bg-brand-orange" style="width: {{ $percent }}%"></div>
</div>
