{{-- Get Involved. Copy: docs/CONTENT.md "Get Involved". --}}
@extends('layouts.app')

@section('title', 'Get Involved')
@section('description', 'However you can help, there is a place for you at ANL Foundation. Join a community group, volunteer, mentor a job-seeker, partner with us or give back.')

@section('content')
    <x-page-header title="Get Involved"
                   subline="However you can help, there's a place for you at ANL."
                   image="images/campaigns/clothes-donation-women.jpg"
                   imageAlt="Women sorting donated clothes outside a building" />

    {{-- Five opportunity cards --}}
    <section aria-labelledby="opportunities-title"
             class="section bg-white"
             x-data="{ type: '{{ old('type', '') }}' }">
        <div class="container-site">
            <x-section-heading id="opportunities-title" title="Find Your Way to Help" />

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                {{-- Join a Community Group --}}
                <div class="reveal rounded-2xl border border-line bg-cream p-6" x-intersect.once="$el.classList.add('is-visible')">
                    <x-icon-tile icon="user-group" tone="white" />
                    <h3 class="mt-5 text-xl">Join a Community Group</h3>
                    <p class="mt-3 text-[0.9375rem] text-muted">Get job alerts, coaching and support in one of our 18 WhatsApp groups.</p>
                    <div class="mt-5">
                        @if (config('anl.whatsapp_join_url'))
                            <x-button href="{{ config('anl.whatsapp_join_url') }}" variant="primary" icon="o-chat-bubble-left-right">
                                Request to Join
                            </x-button>
                        @else
                            <x-button href="#get-involved-form" variant="primary" icon="o-user-plus"
                                      @click="type = 'member'">
                                Request to Join
                            </x-button>
                        @endif
                    </div>
                </div>

                {{-- Volunteer --}}
                <div id="volunteer" class="reveal rounded-2xl border border-line bg-cream p-6" x-intersect.once="$el.classList.add('is-visible')">
                    <x-icon-tile icon="hand-raised" tone="white" />
                    <h3 class="mt-5 text-xl">Volunteer</h3>
                    <p class="mt-3 text-[0.9375rem] text-muted">Help run trainings, outreach and events in your district.</p>
                    <div class="mt-5">
                        <x-button href="#get-involved-form" variant="primary" icon="o-hand-raised"
                                  @click="type = 'volunteer'">
                            Volunteer
                        </x-button>
                    </div>
                </div>

                {{-- Become a Mentor --}}
                <div id="mentor" class="reveal rounded-2xl border border-line bg-cream p-6" x-intersect.once="$el.classList.add('is-visible')">
                    <x-icon-tile icon="academic-cap" tone="white" />
                    <h3 class="mt-5 text-xl">Become a Mentor</h3>
                    <p class="mt-3 text-[0.9375rem] text-muted">In work already? Guide a job-seeker through CVs, interviews and their first months on the job.</p>
                    <div class="mt-5">
                        <x-button href="#get-involved-form" variant="primary" icon="o-academic-cap"
                                  @click="type = 'mentor'">
                            Mentor
                        </x-button>
                    </div>
                </div>

                {{-- Partner With Us --}}
                <div id="partner" class="reveal rounded-2xl border border-line bg-cream p-6" x-intersect.once="$el.classList.add('is-visible')">
                    <x-icon-tile icon="building-office-2" tone="white" />
                    <h3 class="mt-5 text-xl">Partner With Us</h3>
                    <p class="mt-3 text-[0.9375rem] text-muted">Employers, schools, clubs and organisations: share openings, host a training or co-fund a project.</p>
                    <div class="mt-5">
                        <x-button href="#get-involved-form" variant="primary" icon="o-building-office-2"
                                  @click="type = 'partner'">
                            Partner
                        </x-button>
                    </div>
                </div>

                {{-- Give Back --}}
                <div id="member" class="reveal rounded-2xl border border-line bg-sand p-6" x-intersect.once="$el.classList.add('is-visible')">
                    <x-icon-tile icon="heart" tone="white" />
                    <h3 class="mt-5 text-xl">Give Back</h3>
                    <p class="mt-3 text-[0.9375rem] text-muted">Found work through ANL? Join the members who pay it forward.</p>
                    <div class="mt-5">
                        <x-button href="{{ route('donate') }}" variant="donate" icon="o-heart">
                            Donate
                        </x-button>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div id="get-involved-form" class="mt-16 scroll-mt-24">
                @if ($thanks)
                    <div role="status" tabindex="-1" x-data x-init="$el.focus()"
                         class="mx-auto max-w-2xl rounded-2xl border border-line bg-white p-7 shadow-card focus:outline-none sm:p-10">
                        <x-icon-tile icon="check-badge" size="lg" />
                        <h2 class="mt-6">Thank you, {{ $thanks['name'] }}!</h2>
                        <p class="mt-4 text-lg text-muted">Our team will contact you soon about your request to <strong class="font-semibold text-ink">{{ strtolower($thanks['type']) }}</strong>.</p>
                        <x-button href="{{ route('get-involved') }}" variant="white" class="mt-8">
                            Back to Get Involved
                        </x-button>
                    </div>
                @else
                    <div class="mx-auto max-w-2xl rounded-2xl border border-line bg-white p-7 shadow-card sm:p-10">
                        <h2 class="text-2xl">Send Us a Request</h2>
                        <p class="mt-2 text-muted">Fill in the form and our team will be in touch.</p>

                        <form method="POST" action="{{ route('get-involved.store') }}" novalidate
                              class="relative mt-8 space-y-6"
                              @if ($errors->any()) x-init="$nextTick(() => $el.querySelector('[aria-invalid=true]')?.focus())" @endif>
                            @csrf
                            <x-honeypot />

                            <x-field name="type" label="I want to" type="select" required
                                     :options="$types" placeholder="Select an option…"
                                     x-model="type" />

                            <div class="grid gap-6 sm:grid-cols-2">
                                <x-field name="name" label="Full name" required
                                         placeholder="Your full name" autocomplete="name" />
                                <x-field name="email" label="Email address" type="email" required
                                         placeholder="you@example.com" autocomplete="email" />
                            </div>

                            <div class="grid gap-6 sm:grid-cols-2">
                                <x-field name="phone" label="Phone number" type="tel" required
                                         placeholder="+256 700 000000" autocomplete="tel" />
                                <x-field name="district" label="District" placeholder="e.g. Wakiso" autocomplete="address-level2" />
                            </div>

                            <div x-show="type === 'partner'" x-cloak>
                                <x-field name="organisation" label="Organisation name"
                                         placeholder="Your organisation or employer" />
                            </div>

                            <x-field name="message" label="Message" type="textarea"
                                     placeholder="Tell us a little about yourself or your interest…" />

                            <x-button type="submit" variant="primary" size="lg" icon="o-paper-airplane">
                                Send Request
                            </x-button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Closing CTA --}}
    <x-cta-banner title="Every opportunity shared changes a life." class="bg-cream pb-20 lg:pb-28">
        <x-button href="{{ route('donate') }}" variant="donate" icon="o-heart" pill>Donate</x-button>
        <x-button href="{{ route('programs.index') }}" variant="white">Our Programs</x-button>
    </x-cta-banner>
@endsection
