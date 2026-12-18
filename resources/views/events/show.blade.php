{{-- Event detail. Layout: docs/CONTENT.md "Events". --}}
@extends('layouts.app')

@section('title', $event->title)
@section('description', $event->excerpt)
@if ($event->image)
    @section('og_image', $event->image)
@endif

@php
    $isPast = $event->ends_at_or_default->isPast();
    $time = $event->starts_at->format('g:i A').($event->ends_at ? ' – '.$event->ends_at->format('g:i A') : '');
@endphp

@section('content')
    <x-page-header :title="$event->title" :subline="$event->excerpt" :crumbs="['Events' => route('events.index')]"
                   :image="$event->image_url" imageAlt="" />

    <section aria-label="Event details" class="bg-white pb-20 pt-12 lg:pb-28 lg:pt-16">
        <div class="container-site grid gap-12 lg:grid-cols-3 lg:gap-14">
            <div class="lg:col-span-2">
                <div class="rich-text">{!! $event->body !!}</div>
                <x-share-links :url="route('events.show', $event->slug)" :title="$event->title" class="mt-10" />
            </div>

            <aside aria-label="When and where">
                <x-card class="p-7 lg:sticky lg:top-28" :reveal="false">
                    <ul class="space-y-5">
                        <li class="flex gap-4">
                            <x-icon-tile icon="calendar-days" size="sm" />
                            <div>
                                <p class="text-sm text-muted">Date and time</p>
                                <p class="font-semibold">
                                    <time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->format('l j F Y') }}</time><br>{{ $time }}
                                </p>
                            </div>
                        </li>
                        @if ($event->venue_label)
                            <li class="flex gap-4">
                                <x-icon-tile icon="map-pin" size="sm" />
                                <div>
                                    <p class="text-sm text-muted">Venue</p>
                                    <p class="font-semibold">{{ $event->venue_label }}</p>
                                    <a href="{{ $event->maps_url }}" target="_blank" rel="noopener" class="mt-1 inline-block text-sm font-semibold text-brand-green underline">
                                        Open in Google Maps<span class="sr-only"> (opens in a new tab)</span>
                                    </a>
                                </div>
                            </li>
                        @endif
                    </ul>

                    <div class="mt-7 flex flex-col gap-3">
                        @if ($isPast)
                            <p class="rounded-lg bg-cream px-4 py-3 text-sm font-medium text-muted">This event has ended.</p>
                        @elseif ($event->registration_url)
                            <x-button href="{{ $event->registration_url }}" target="_blank" rel="noopener" icon-right="o-arrow-top-right-on-square">Register</x-button>
                        @else
                            <x-button href="{{ url('/contact') }}">Contact us to attend</x-button>
                        @endif
                        @unless ($isPast)
                            <x-button href="{{ route('events.ics', $event->slug) }}" variant="white" icon="o-calendar-days">Add to calendar</x-button>
                        @endunless
                    </div>
                </x-card>
            </aside>
        </div>
    </section>

    @if ($eventPhotos->isNotEmpty())
        @php
            $lbPhotos = $eventPhotos->map(fn ($p) => [
                'url'     => $p->image_url,
                'alt'     => $p->alt,
                'caption' => $p->caption ?? '',
            ])->values()->all();
        @endphp
        <section aria-labelledby="event-photos-title" class="section bg-cream"
                 x-data="lightbox(@js($lbPhotos))"
                 @keydown.window="onKey($event)">
            <div class="container-site">
                <div class="mb-8 flex items-end justify-between gap-4">
                    <x-section-heading id="event-photos-title" title="Photos from this event" />
                    <a href="{{ route('gallery') }}" class="shrink-0 text-sm font-semibold text-brand-green underline underline-offset-2 hover:text-brand-green-dark">
                        View full gallery →
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($lbPhotos as $i => $photo)
                        <button type="button" id="thumb-{{ $i }}" @click="openAt({{ $i }})"
                                class="group block w-full overflow-hidden rounded-xl border border-line hover:border-brand-green focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-2">
                            <img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] }}" loading="lazy" width="400" height="300"
                                 class="aspect-[4/3] w-full object-cover">
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Lightbox --}}
            <div x-show="open" x-cloak x-ref="lb"
                 role="dialog" aria-modal="true" aria-label="Photo lightbox"
                 @touchstart.passive="touchStart($event)"
                 @touchend.passive="touchEnd($event)"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-ink/90">
                <button type="button" x-ref="closeBtn" @click="close()" aria-label="Close lightbox"
                        class="absolute right-4 top-4 grid size-11 place-items-center rounded-lg bg-white/10 text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <x-heroicon-o-x-mark class="size-6" aria-hidden="true" />
                </button>
                <button type="button" @click="prev()" :class="photos.length <= 1 ? 'invisible' : ''" aria-label="Previous photo"
                        class="absolute left-2 top-1/2 -translate-y-1/2 grid size-11 place-items-center rounded-lg bg-white/10 text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-4">
                    <x-heroicon-o-chevron-left class="size-6" aria-hidden="true" />
                </button>
                <div class="mx-14 flex max-h-screen max-w-5xl flex-col items-center sm:mx-20" @click.stop>
                    <img :src="photo.url" :alt="photo.alt" class="max-h-[80vh] max-w-full object-contain">
                    <div class="mt-3 flex w-full items-start justify-between gap-4 px-1">
                        <p x-text="photo.caption" class="text-sm text-white/80"></p>
                        <p x-text="`${index + 1} / ${photos.length}`" class="shrink-0 text-sm font-semibold tabular-nums text-white/60"></p>
                    </div>
                </div>
                <button type="button" @click="next()" :class="photos.length <= 1 ? 'invisible' : ''" aria-label="Next photo"
                        class="absolute right-2 top-1/2 -translate-y-1/2 grid size-11 place-items-center rounded-lg bg-white/10 text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-4">
                    <x-heroicon-o-chevron-right class="size-6" aria-hidden="true" />
                </button>
            </div>
        </section>
    @endif

    @if (count($more) > 0)
        <section aria-labelledby="more-title" class="{{ $eventPhotos->isNotEmpty() ? 'section bg-white' : 'section bg-cream' }}">
            <div class="container-site">
                <x-section-heading id="more-title" title="More Events" />
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($more as $other)
                        <x-event-card :event="$other" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
