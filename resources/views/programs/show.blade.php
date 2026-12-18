{{-- Program detail. Static data: App\Support\Programs (copy from docs/CONTENT.md "Programs"). --}}
@extends('layouts.app')

@section('title', $program['title'])
@section('description', $program['excerpt'])
@if ($program['image'])
    @section('og_image', $program['image'])
@endif

@section('content')
    <x-page-header :title="$program['title']" :subline="$program['excerpt']" :crumbs="['Programs' => route('programs.index')]" class="pb-16 lg:pb-24" />

    @if ($program['image'])
        <div class="bg-cream">
            <div class="container-site">
                <x-img :src="$program['image']" alt="" eager sizes="(min-width: 1280px) 1240px, 100vw"
                       class="relative -mb-16 aspect-[16/9] w-full rounded-2xl object-cover shadow-card lg:-mb-24 lg:aspect-[21/9]" />
            </div>
        </div>
    @endif

    <section aria-label="About this program" class="bg-white pb-20 pt-28 lg:pb-28 lg:pt-36">
        <div class="container-site grid gap-12 lg:grid-cols-3 lg:gap-16">
            <div class="rich-text lg:col-span-2">
                {!! $program['body'] !!}
            </div>

            <aside aria-label="Support this program">
                <x-card class="p-7 lg:sticky lg:top-28" :reveal="false">
                    <x-icon-tile :icon="$program['icon']" />
                    <p class="mt-5 font-serif text-2xl leading-tight">{{ $program['title'] }}</p>
                    <div class="mt-6 flex flex-col gap-3">
                        <x-button href="{{ url('/donate') }}" variant="donate" icon="o-heart" pill>Donate</x-button>
                        <x-button href="{{ url('/get-involved') }}" variant="white">Get Involved</x-button>
                    </div>
                </x-card>
            </aside>
        </div>
    </section>

    @if (count($campaigns) > 0)
        <section aria-labelledby="related-title" class="section bg-cream">
            <div class="container-site">
                <x-section-heading id="related-title" title="Related Campaigns" />
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($campaigns as $campaign)
                        <x-campaign-card :campaign="$campaign" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section aria-labelledby="others-title" @class(['section', 'bg-white' => count($campaigns) > 0, 'bg-cream' => count($campaigns) === 0])>
        <div class="container-site">
            <x-section-heading id="others-title" title="Other Programs" />
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($others as $other)
                    <x-program-card :program="$other" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
