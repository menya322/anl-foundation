{{-- Donate. Copy: docs/CONTENT.md "Donate". Payment details: config('anl.payments'). --}}
@extends('layouts.app')

@section('title', 'Donate')
@section('description', 'Your gift helps a young Ugandan gain skills, find work and build a future. Give to ANL Foundation by MTN Mobile Money, Airtel Money or bank transfer, or make a pledge.')

@php
    $chips = [20000, 50000, 100000, 250000];
@endphp

@section('content')
    <x-page-header title="Donate"
                   subline="Your gift helps a young Ugandan gain skills, find work and build a future, and strengthens the communities around them."
                   image="images/campaigns/donated-supplies-yellow-gate.jpg"
                   imageAlt="Volunteers with donated food and supplies outside a gate" />

    {{-- Ways to give --}}
    <section aria-labelledby="ways-title" class="section bg-white">
        <div class="container-site">
            <x-section-heading id="ways-title" title="Ways to Give" />
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['mtn', 'airtel', 'bank'] as $method)
                    <x-card class="p-6">
                        <x-payment-method :method="$method" />
                    </x-card>
                @endforeach
                <div class="reveal rounded-2xl border border-dashed border-line bg-cream p-6" x-data x-intersect.once="$el.classList.add('is-visible')">
                    <div class="flex items-center gap-3">
                        <x-icon-tile icon="credit-card" tone="white" />
                        <h3 class="text-xl text-muted">Card &amp; international giving</h3>
                    </div>
                    <p class="mt-4 text-[0.9375rem] text-muted">Coming soon.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Pledge form / thank-you --}}
    <section aria-labelledby="pledge-title" class="section bg-cream">
        <div class="container-site grid gap-12 lg:grid-cols-5 lg:gap-14">
            <div class="lg:col-span-3">
                @if ($thanks)
                    <div id="thank-you" role="status" tabindex="-1" x-data x-init="$el.focus()"
                         class="rounded-2xl border border-line bg-white p-7 shadow-card focus:outline-none sm:p-10">
                        <x-icon-tile icon="check-badge" size="lg" />
                        <h2 id="pledge-title" class="mt-6">Thank you, {{ $thanks['name'] }}!</h2>
                        <p class="mt-4 text-lg">
                            We’ve received your pledge of <strong class="font-semibold">{{ ugx($thanks['amount']) }}</strong>@if ($thanks['campaign']) for <strong class="font-semibold">{{ $thanks['campaign'] }}</strong>@endif.
                            @if ($thanks['method'] !== 'other') Please send your gift using these details: @else We’ll contact you to arrange your gift. @endif
                        </p>
                        @if ($thanks['method'] !== 'other')
                            <x-payment-method :method="$thanks['method']" class="mt-6 rounded-2xl border border-line bg-cream p-6" />
                        @endif
                        <x-button href="{{ route('donate') }}" variant="white" class="mt-8">Make another pledge</x-button>
                    </div>
                @else
                    <div class="rounded-2xl border border-line bg-white p-7 shadow-card sm:p-10">
                        <h2 id="pledge-title">Make a Pledge</h2>

                        <form method="POST" action="{{ route('donate.store') }}" novalidate class="relative mt-8 space-y-6"
                              x-data="{ amount: @js((string) old('amount', '')) }"
                              @if ($errors->any()) x-init="$nextTick(() => $el.querySelector('[aria-invalid=true]')?.focus())" @endif>
                            @csrf
                            <x-honeypot />

                            <div class="grid gap-6 sm:grid-cols-2">
                                <x-field name="name" label="Full name" required autocomplete="name" />
                                <x-field name="email" type="email" label="Email" required autocomplete="email" />
                                <x-field name="phone" type="tel" label="Phone" required autocomplete="tel" placeholder="+256 …" />
                                <x-field name="method" type="select" label="Payment method" required :options="$methods" placeholder="Choose a method" />
                            </div>

                            <div class="space-y-3">
                                <div class="flex flex-wrap gap-2" role="group" aria-label="Quick amounts">
                                    @foreach ($chips as $chip)
                                        <button type="button" @click="amount = '{{ $chip }}'" :aria-pressed="(amount === '{{ $chip }}').toString()"
                                                class="rounded-lg border px-4 py-2 text-sm font-semibold transition-colors"
                                                :class="amount === '{{ $chip }}' ? 'border-brand-green bg-brand-green text-white' : 'border-line bg-white text-ink hover:border-brand-green'">
                                            {{ number_format($chip) }}
                                        </button>
                                    @endforeach
                                    <button type="button" @click="amount = ''; $nextTick(() => $refs.amount.focus())"
                                            class="rounded-lg border border-line bg-white px-4 py-2 text-sm font-semibold text-ink transition-colors hover:border-brand-green">
                                        Other
                                    </button>
                                </div>
                                <x-field name="amount" label="Amount (UGX)" required inputmode="numeric" x-model="amount" x-ref="amount" placeholder="e.g. 50000" />
                            </div>

                            <x-field name="campaign_slug" type="select" label="Campaign" :options="collect($campaigns)->pluck('title', 'slug')->all()"
                                     :value="$selectedCampaign" placeholder="No specific campaign" />
                            <x-field name="message" type="textarea" label="Message" />

                            <x-button type="submit" variant="donate" icon="o-heart" size="lg" pill>Submit pledge</x-button>
                        </form>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 lg:col-span-2" aria-label="About your gift">
                <x-card class="p-7">
                    <h2 class="text-2xl">Your gift helps us</h2>
                    <x-checklist class="mt-5" :items="[
                        'Coach a job-seeker',
                        'Equip a young entrepreneur',
                        'Support a person with a disability into work',
                        'Care for children in our partner homes',
                    ]" />
                </x-card>
                <div class="flex gap-4 rounded-2xl bg-sand p-7">
                    <x-heroicon-o-shield-check class="size-7 shrink-0 text-brand-orange-dark" aria-hidden="true" />
                    <p>We are accountable to our members and donors. <a href="{{ url('/contact') }}" class="font-semibold text-brand-green underline">Contact us</a> any time to ask how funds are used.</p>
                </div>
            </aside>
        </div>
    </section>
@endsection
