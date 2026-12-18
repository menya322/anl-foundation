{{-- Campaign detail. Static data: App\Support\Campaigns (copy from docs/CONTENT.md "Campaigns"). --}}
@extends('layouts.app')

@section('title', $campaign['title'])
@section('description', $campaign['excerpt'])
@if ($campaign['image'])
    @section('og_image', $campaign['image'])
@endif

@php $pledgeUrl = route('donate', ['campaign' => $campaign['slug']]); @endphp

@section('content')
    <x-page-header :title="$campaign['title']" :subline="$campaign['excerpt']" :crumbs="['Campaigns' => route('campaigns.index')]"
                   :image="$campaign['image_url']" imageAlt="" />

    <section aria-label="Campaign details" class="bg-white pb-20 pt-12 lg:pb-28 lg:pt-16">
        <div class="container-site grid gap-12 lg:grid-cols-3 lg:gap-14">
            <div class="lg:col-span-2">
                <div class="rich-text">{!! $campaign['body'] !!}</div>

                {{-- How to give --}}
                <div id="how-to-give" class="mt-12 rounded-2xl border border-line bg-cream p-6 sm:p-8">
                    <h2 class="text-2xl sm:text-3xl">How to Give</h2>
                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        @foreach (['mtn', 'airtel', 'bank'] as $method)
                            <x-payment-method :method="$method" compact class="rounded-2xl border border-line bg-white p-5" />
                        @endforeach
                    </div>
                    <x-button href="{{ $pledgeUrl }}" variant="donate" icon="o-heart" pill class="mt-6">Pledge to this campaign</x-button>
                </div>

                <x-share-links :url="route('campaigns.show', $campaign['slug'])" :title="$campaign['title']" class="mt-10" />
            </div>

            {{-- Progress card --}}
            <aside aria-label="Funding progress">
                <x-card class="p-7 lg:sticky lg:top-28" :reveal="false">
                    <p class="text-sm text-muted">Raised</p>
                    <p class="mt-1 font-serif text-4xl leading-none">{{ ugx($campaign['raised_amount']) }}</p>
                    <p class="mt-2 text-sm text-muted">of {{ ugx($campaign['goal_amount']) }} goal</p>

                    <x-progress :percent="$campaign['percent']" class="mt-6 h-3" :label="$campaign['title'].' funding progress'" />

                    <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-line pt-5">
                        <div>
                            <dt class="text-sm text-muted">Funded</dt>
                            <dd class="font-serif text-2xl">{{ $campaign['percent'] }}%</dd>
                        </div>
                        @if (! is_null($campaign['days_left']))
                            <div>
                                <dt class="text-sm text-muted">Days left</dt>
                                <dd class="font-serif text-2xl">{{ $campaign['days_left'] }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-6 flex flex-col gap-3">
                        <x-button href="{{ $pledgeUrl }}" variant="donate" icon="o-heart" pill>Pledge to this campaign</x-button>
                        <x-button href="#how-to-give" variant="white">How to Give</x-button>
                    </div>

                    @if ($campaign['program'])
                        <p class="mt-6 border-t border-line pt-5 text-sm">
                            <span class="text-muted">Program:</span>
                            <a href="{{ route('programs.show', $campaign['program']['slug']) }}" class="font-semibold text-brand-green hover:underline">{{ $campaign['program']['title'] }}</a>
                        </p>
                    @endif
                </x-card>
            </aside>
        </div>
    </section>
@endsection
