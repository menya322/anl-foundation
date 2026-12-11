{{-- Gallery – single page, all photos, filtered by category. --}}
@extends('layouts.app')

@section('title', 'Gallery')
@section('description', 'Moments from ANL Foundation\'s trainings, outreaches and community work across Uganda.')

@section('content')
    <x-page-header title="Gallery"
                   subline="Moments from our trainings, outreaches and community work."
                   image="images/about/community-group-photo-courtyard.jpg"
                   imageAlt="A large community group gathered for a photo" />

    <section aria-label="Photo gallery"
             class="bg-white pb-20 pt-0 lg:pb-28"
             x-data="galleryPage(@js($photosJson), @js($activeCategory))"
             @keydown.window="onKey($event)">

        {{-- Sticky category chips --}}
        <div class="sticky top-20 z-30 border-b border-line bg-white py-4 shadow-sm">
            <div class="container-site">
                <div class="flex gap-2 overflow-x-auto pb-1" role="list" aria-label="Filter by category">
                    <a href="{{ route('gallery') }}"
                       role="listitem"
                       @click.prevent="setCategory('all')"
                       :aria-current="activeCategory === 'all' ? 'true' : 'false'"
                       :class="activeCategory === 'all'
                           ? 'bg-brand-green text-white'
                           : 'border border-line bg-cream text-ink hover:bg-sand'"
                       class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold transition-colors">
                        All
                        <span class="tabular-nums opacity-70">({{ $totalCount }})</span>
                    </a>

                    @foreach ($categories as $cat)
                        <a href="{{ route('gallery', ['category' => $cat->value]) }}"
                           role="listitem"
                           @click.prevent="setCategory('{{ $cat->value }}')"
                           :aria-current="activeCategory === '{{ $cat->value }}' ? 'true' : 'false'"
                           :class="activeCategory === '{{ $cat->value }}'
                               ? 'bg-brand-green text-white'
                               : 'border border-line bg-cream text-ink hover:bg-sand'"
                           class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold transition-colors">
                            {{ $cat->label() }}
                            <span class="tabular-nums opacity-70">({{ $counts[$cat->value] ?? 0 }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="container-site pt-10">
            @if ($totalCount === 0)
                <div class="rounded-2xl border border-dashed border-line bg-cream p-16 text-center">
                    <x-icon-tile icon="photo" class="mx-auto" />
                    <p class="mt-4 text-muted">No photos yet.</p>
                </div>
            @else
                {{-- Photo grid --}}
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
                    <template x-for="(photo, i) in visiblePhotos" :key="photo.id">
                        <button type="button"
                                :id="'gthumb-' + i"
                                @click="openLb(i)"
                                class="group aspect-square overflow-hidden rounded-lg border border-transparent transition-colors hover:border-brand-green focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-green focus-visible:ring-offset-1">
                            <img :src="photo.url" :alt="photo.alt"
                                 loading="lazy" width="400" height="400" decoding="async"
                                 class="size-full object-cover">
                        </button>
                    </template>
                </div>

                {{-- Empty state when category has no photos --}}
                <div x-show="filtered.length === 0" class="py-16 text-center">
                    <x-icon-tile icon="photo" class="mx-auto" />
                    <p class="mt-4 text-muted">No photos in this category.</p>
                </div>

                {{-- Show more --}}
                <div x-show="hasMore" x-cloak class="mt-10 text-center">
                    <x-button variant="white" x-on:click="showMore()">
                        Show more photos
                    </x-button>
                </div>
            @endif
        </div>

        {{-- Lightbox --}}
        <div x-show="lb" x-cloak x-ref="lbDialog"
             role="dialog" aria-modal="true" aria-label="Photo lightbox"
             @touchstart.passive="touchStart($event)"
             @touchend.passive="touchEnd($event)"
             class="fixed inset-0 z-50 flex items-center justify-center bg-ink/90">

            {{-- Close --}}
            <button type="button" x-ref="lbClose" @click="closeLb()"
                    aria-label="Close lightbox"
                    class="absolute right-4 top-4 grid size-11 place-items-center rounded-lg bg-white/10 text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <x-heroicon-o-x-mark class="size-6" aria-hidden="true" />
            </button>

            {{-- Prev --}}
            <button type="button" @click="prevLb()"
                    :class="filtered.length <= 1 ? 'invisible' : ''"
                    aria-label="Previous photo"
                    class="absolute left-2 top-1/2 -translate-y-1/2 grid size-11 place-items-center rounded-lg bg-white/10 text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-4">
                <x-heroicon-o-chevron-left class="size-6" aria-hidden="true" />
            </button>

            {{-- Image + meta --}}
            <div class="mx-14 flex max-h-screen max-w-5xl flex-col items-center sm:mx-20" @click.stop>
                <img :src="lbPhoto.url" :alt="lbPhoto.alt" class="max-h-[80vh] max-w-full object-contain">
                <div class="mt-3 flex w-full items-start justify-between gap-4 px-1">
                    <p x-text="lbPhoto.caption" class="text-sm text-white/80"></p>
                    <p x-text="`${lbIndex + 1} / ${filtered.length}`"
                       class="shrink-0 text-sm font-semibold tabular-nums text-white/60"></p>
                </div>
            </div>

            {{-- Next --}}
            <button type="button" @click="nextLb()"
                    :class="filtered.length <= 1 ? 'invisible' : ''"
                    aria-label="Next photo"
                    class="absolute right-2 top-1/2 -translate-y-1/2 grid size-11 place-items-center rounded-lg bg-white/10 text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-4">
                <x-heroicon-o-chevron-right class="size-6" aria-hidden="true" />
            </button>
        </div>
    </section>
@endsection
