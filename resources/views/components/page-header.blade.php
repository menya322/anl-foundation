{{-- Inner-page header: breadcrumb, title and subline in the logo colours (green with an orange accent). Optional $image becomes a full-bleed background with the wording on a solid cream card. $crumbs = ['Label' => url, ...]; the title is the last crumb. --}}
@props(['title', 'subline' => null, 'crumbs' => [], 'image' => null, 'imageAlt' => ''])

@php
    $onPhoto = (bool) $image;
@endphp

<header {{ $attributes->class(['relative isolate overflow-hidden', 'bg-cream' => ! $onPhoto]) }}>
    @if ($image)
        <div class="absolute inset-0">
            <x-img :src="$image" :alt="$imageAlt" class="size-full object-cover"
                   sizes="100vw" eager />
        </div>
    @else
        <div class="dot-pattern absolute inset-y-0 right-0 hidden w-1/3 md:block" aria-hidden="true"></div>
    @endif

    <div class="container-site relative z-10 py-14 lg:py-20">
        <div @class(['max-w-3xl rounded-2xl bg-cream p-7 shadow-card sm:p-10 lg:p-12' => $onPhoto])>
            <span class="mb-5 block h-1.5 w-16 rounded-full bg-brand-orange" aria-hidden="true"></span>

            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-1.5 text-sm text-muted">
                    <li><a href="{{ route('home') }}" class="font-medium text-brand-green hover:underline">Home</a></li>
                    @foreach ($crumbs as $label => $href)
                        <li aria-hidden="true"><x-heroicon-o-chevron-right class="size-3.5" /></li>
                        <li><a href="{{ $href }}" class="font-medium text-brand-green hover:underline">{{ $label }}</a></li>
                    @endforeach
                    <li aria-hidden="true"><x-heroicon-o-chevron-right class="size-3.5" /></li>
                    <li aria-current="page" class="font-medium text-ink">{{ $title }}</li>
                </ol>
            </nav>
            <h1 class="mt-5 max-w-3xl text-brand-green">{{ $title }}</h1>
            @if ($subline)
                <p class="mt-5 max-w-2xl text-lg text-brand-orange-ink">{{ $subline }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</header>
