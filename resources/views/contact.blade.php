{{-- Contact. Copy: docs/CONTENT.md "Contact". --}}
@extends('layouts.app')

@section('title', 'Contact Us')
@section('description', 'Questions, partnerships or media enquiries? Reach out to ANL Foundation in Wakiso, Uganda.')

@php
    $phones = fact('phones') ?: array_filter([fact('phone')]);

    $details = array_filter(array_merge(
        [[
            'icon' => 'map-pin',
            'label' => 'Location',
            'text' => collect([fact('address'), fact('location')])->filter()->implode(', '),
        ]],
        array_map(fn ($number) => [
            'icon' => 'phone',
            'label' => 'Phone',
            'text' => $number,
            'href' => 'tel:'.preg_replace('/[^+\d]/', '', $number),
        ], $phones),
        [[
            'icon' => 'envelope',
            'label' => 'Email',
            'text' => fact('email'),
            'href' => fact('email') ? 'mailto:'.fact('email') : null,
        ], [
            'icon' => 'clock',
            'label' => 'Office hours',
            'text' => fact('hours'),
        ]],
    ), fn ($row) => $row['text']);

    $socials = array_filter(config('anl.socials', []));
    $socialLabels = ['linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'x' => 'X', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'];
@endphp

@section('content')
    <x-page-header title="Contact Us"
                   subline="Questions, partnerships or media enquiries? We'd love to hear from you."
                   image="images/events/seminar-group-photo.jpg"
                   imageAlt="Participants posing for a group photo after a seminar" />

    <section id="contact-form" aria-labelledby="contact-section-title" class="section scroll-mt-24 bg-white">
        <div class="container-site grid gap-12 lg:grid-cols-5 lg:gap-14">

            {{-- Left: detail cards + socials --}}
            <div class="space-y-8 lg:col-span-2">
                <h2 id="contact-section-title" class="sr-only">Contact information and form</h2>

                @if ($details)
                    <div class="space-y-4">
                        @foreach ($details as $row)
                            <div class="reveal flex items-start gap-4 rounded-2xl border border-line bg-cream p-5"
                                 x-data x-intersect.once="$el.classList.add('is-visible')">
                                <x-icon-tile :icon="$row['icon']" size="sm" tone="white" />
                                <div>
                                    <p class="text-sm font-semibold uppercase tracking-[.12em] text-brand-orange-dark">{{ $row['label'] }}</p>
                                    @if (!empty($row['href']))
                                        <a href="{{ $row['href'] }}" class="mt-1 font-medium text-ink hover:text-brand-green hover:underline">
                                            {{ $row['text'] }}
                                        </a>
                                    @else
                                        <p class="mt-1 font-medium text-ink">{{ $row['text'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-line bg-sand p-6">
                        <p class="text-muted">Contact details coming soon.</p>
                    </div>
                @endif

                @if ($socials)
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[.12em] text-brand-orange-dark">Follow Us</p>
                        <ul class="mt-3 flex flex-wrap gap-3" aria-label="Social media">
                            @foreach ($socials as $network => $link)
                                <li>
                                    <a href="{{ $link }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-cream px-4 py-2 text-sm font-semibold text-ink hover:border-brand-green hover:text-brand-green">
                                        {{ $socialLabels[$network] ?? ucfirst($network) }}
                                        <x-heroicon-o-arrow-top-right-on-square class="size-3.5" aria-hidden="true" />
                                        <span class="sr-only">(opens in a new tab)</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Right: form --}}
            <div class="lg:col-span-3">
                @if ($thanks)
                    <div role="status" tabindex="-1" x-data x-init="$el.focus()"
                         class="rounded-2xl border border-line bg-white p-7 shadow-card focus:outline-none sm:p-10">
                        <x-icon-tile icon="check-badge" size="lg" />
                        <h2 class="mt-6">Thanks for reaching out, {{ $thanks['name'] }}!</h2>
                        <p class="mt-4 text-lg text-muted">We'll reply within [TODO] working days.</p>
                        <x-button href="{{ route('contact') }}" variant="white" class="mt-8">
                            Send another message
                        </x-button>
                    </div>
                @else
                    <div class="rounded-2xl border border-line bg-white p-7 shadow-card sm:p-10">
                        <h2 class="text-2xl">Send a Message</h2>

                        <form method="POST" action="{{ route('contact.store') }}" novalidate
                              class="relative mt-8 space-y-6"
                              @if ($errors->any()) x-data x-init="$nextTick(() => $el.querySelector('[aria-invalid=true]')?.focus())" @endif>
                            @csrf
                            <x-honeypot />

                            <div class="grid gap-6 sm:grid-cols-2">
                                <x-field name="name" label="Full name" required
                                         placeholder="Your full name" autocomplete="name" />
                                <x-field name="email" label="Email address" type="email" required
                                         placeholder="you@example.com" autocomplete="email" />
                            </div>

                            <div class="grid gap-6 sm:grid-cols-2">
                                <x-field name="phone" label="Phone number" type="tel"
                                         placeholder="+256 700 000000" autocomplete="tel" />
                                <x-field name="subject" label="Subject" required
                                         placeholder="How can we help?" />
                            </div>

                            <x-field name="message" label="Message" type="textarea" required
                                     placeholder="Tell us more…" />

                            <x-button type="submit" variant="primary" size="lg" icon="o-paper-airplane">
                                Send Message
                            </x-button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Lazy-loaded Google Maps --}}
    <div class="bg-white pb-20 lg:pb-28">
        <div class="container-site">
            <div class="overflow-hidden rounded-2xl border border-line">
                <iframe
                    loading="lazy"
                    title="ANL Foundation location: Wakiso, Uganda"
                    src="https://www.google.com/maps?q=Wakiso,+Uganda&output=embed"
                    width="100%"
                    height="360"
                    style="border:0;"
                    allowfullscreen=""
                    referrerpolicy="no-referrer-when-downgrade"
                    class="block"
                ></iframe>
            </div>
        </div>
    </div>
@endsection
