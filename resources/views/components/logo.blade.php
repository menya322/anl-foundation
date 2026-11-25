{{-- ANL logo. Falls back to a serif wordmark with an orange heart if the image file is missing. --}}
@props(['size' => 56])

@php $path = 'images/logo/anl-logo.png'; @endphp

@if (file_exists(public_path($path)))
    <img src="{{ asset($path) }}" alt="{{ config('anl.name') }} logo" width="{{ $size }}" height="{{ $size }}"
         {{ $attributes->class('block shrink-0') }}>
@else
    <span {{ $attributes->class('inline-flex items-center gap-1.5 font-serif text-2xl leading-none text-brand-green') }}>
        {{ config('anl.name') }}
        <x-heroicon-o-heart class="size-4 text-brand-orange" aria-hidden="true" />
    </span>
@endif
