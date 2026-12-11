{{-- Home. Copy: docs/CONTENT.md "Home". Images: docs/IMAGE_MAP.md. Order follows CLAUDE.md §3 signature elements. --}}
@extends('layouts.app')

@section('description', 'What began in 2019 as one WhatsApp group sharing job adverts is now a community of 20,000+ Ugandans helping each other find work, build skills and give back.')

@php
    $videoUrl = config('anl.video_url');
    $partners = config('anl.partners', []);
    $avatars = [
        ['src' => 'images/people/ceo-portrait-blue-blazer.jpg', 'pos' => 'object-[50%_30%]'],
        ['src' => 'images/people/man-headshot.jpg', 'pos' => 'object-center'],
        ['src' => 'images/about/man-holding-anl-sign.jpg', 'pos' => 'object-[78%_22%]'],
        ['src' => 'images/campaigns/childrens-home-visit-man-child.jpg', 'pos' => 'object-[55%_32%]'],
    ];
@endphp

@section('content')
    {{-- 1. Hero --}}
    <section aria-labelledby="hero-title" class="relative overflow-hidden bg-cream">
        <div class="container-site grid items-center gap-12 pb-16 pt-10 lg:grid-cols-[1.15fr_0.85fr] lg:gap-10 lg:pb-24 lg:pt-16">
            <div>
                <h1 id="hero-title" class="text-[clamp(2.4rem,4.1vw,3.25rem)]">
                    Empowering Youth.<br>
                    Creating <span class="text-brand-orange-dark">Jobs.</span><br>
                    Transforming Communities.
                </h1>
                <p class="mt-6 max-w-[34rem] text-lg leading-relaxed text-muted">
                    What began in 2019 as one WhatsApp group sharing job adverts is now a community of 20,000+ Ugandans helping each other find work, build skills and give back.
                </p>

                <div class="mt-9 flex flex-wrap gap-3">
                    <x-button href="{{ url('/donate') }}" icon="o-heart" size="lg">Donate Now</x-button>
                    <x-button href="{{ url('/programs') }}" variant="white" size="lg" icon-right="o-play-circle">Explore Our Work</x-button>
                </div>

                <div class="mt-10 flex items-center gap-4">
                    <div class="flex -space-x-3" aria-hidden="true">
                        @foreach ($avatars as $avatar)
                            <x-img :src="$avatar['src']" alt="" sizes="48px"
                                   class="size-11 rounded-full object-cover ring-[3px] ring-cream {{ $avatar['pos'] }}" />
                        @endforeach
                    </div>
                    <p class="text-sm leading-snug">Join <strong class="font-semibold">20,000+</strong> members<br class="sm:hidden"> across Uganda</p>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-[21rem] sm:max-w-sm lg:max-w-none">
                <div class="dot-pattern absolute -inset-6 sm:-inset-8" aria-hidden="true"></div>

                <div class="relative rounded-2xl bg-white p-2.5 shadow-card">
                    <x-img src="images/hero/hero-childrens-home-donation-group.jpg" eager
                           alt="ANL members and children gathered with donated supplies outside a children's home"
                           sizes="(min-width: 1024px) 510px, (min-width: 640px) 384px, 100vw"
                           class="aspect-[4/5] w-full rounded-xl object-cover object-[50%_38%]" />
                </div>

                <span class="absolute -left-3 top-[20%] size-3.5 rounded-full bg-dot-red" aria-hidden="true"></span>
                <span class="absolute -top-3 right-[14%] size-3 rounded-full bg-dot-blue" aria-hidden="true"></span>
                <span class="absolute -right-2 top-[54%] size-4 rounded-full bg-brand-orange" aria-hidden="true"></span>
                <span class="absolute -left-4 bottom-[10%] size-3 rounded-full bg-dot-green" aria-hidden="true"></span>
            </div>
        </div>
    </section>

    {{-- 2. Value cards + stats --}}
    <section aria-labelledby="values-title" class="bg-cream pb-20 lg:pb-28">
        <div class="container-site">
            <h2 id="values-title" class="sr-only">What we stand for</h2>
            @include('partials.value-cards')
            @include('partials.stats-strip', ['class' => 'mt-10'])
        </div>
    </section>

    @if ($partners)
        <section aria-labelledby="partners-title" class="border-y border-line bg-white py-12">
            <div class="container-site">
                <h2 id="partners-title" class="text-center font-sans text-sm font-semibold text-muted">Trusted by</h2>
                <ul class="mt-6 flex flex-wrap items-center justify-center gap-x-12 gap-y-6">
                    @foreach ($partners as $partner)
                        <li><img src="{{ asset($partner['logo']) }}" alt="{{ $partner['name'] }}" class="h-12 w-auto" loading="lazy" height="48"></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- 3. About block --}}
    <section aria-labelledby="about-title" class="section bg-white">
        <div class="container-site grid items-center gap-14 lg:grid-cols-2 lg:gap-20">
            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="dot-pattern absolute -inset-4 sm:-inset-8" aria-hidden="true"></div>
                <div class="relative w-[88%] overflow-hidden rounded-2xl">
                    <x-img src="images/about/community-group-photo-courtyard.jpg" alt="A large community group gathered for a photo"
                           sizes="(min-width: 1024px) 500px, 88vw" class="aspect-[4/3] size-full object-cover" />
                </div>
                <div class="absolute bottom-0 right-0 aspect-[4/3] w-[42%] overflow-hidden rounded-xl ring-8 ring-white">
                    <x-img src="images/about/team-at-thumbs-up-uganda-wall.jpg" alt="ANL volunteers at a school wall painted Thumbs Up Uganda"
                           sizes="(min-width: 1024px) 240px, 42vw" class="size-full object-cover" />
                </div>
            </div>

            <div>
                <x-section-heading id="about-title" eyebrow="About us" title="From One WhatsApp Group / To 20,000 Changemakers." />
                <p class="mt-5">
                    ANL Foundation is a Ugandan NGO based in Wakiso. It began in June 2019, when Abdul Noor Luttamaguzi started a WhatsApp group of 250 people. He shared job adverts there and coached members on CVs, cover letters, aptitude tests and interviews, for free.
                </p>
                <p class="mt-4">
                    Members who got jobs chose to give back, and that spirit still powers everything we do.
                </p>
                <x-checklist class="mt-6" :items="[
                    'Free career coaching and job opportunities',
                    'Skills, vocational training and business support',
                    'Employment and inclusion for persons with disabilities',
                    'Health, water, education and agriculture projects',
                ]" />
                <div class="mt-8 flex flex-wrap items-center gap-6">
                    <x-button href="{{ url('/about') }}">Learn More<span class="sr-only"> about ANL Foundation</span></x-button>
                    @if ($videoUrl)
                        <a href="{{ $videoUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-3 font-semibold hover:text-brand-green">
                            <span class="grid size-11 place-items-center rounded-full bg-sand text-brand-orange-dark">
                                <x-heroicon-o-play class="size-5" aria-hidden="true" />
                            </span>
                            Watch Our Story<span class="sr-only"> (opens in a new tab)</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Programs --}}
    <section aria-labelledby="programs-title" class="section bg-cream">
        <div class="container-site">
            <x-section-heading id="programs-title" align="center" eyebrow="Our programs" title="Six Ways We Create Lasting Change"
                               sub="Practical support that moves people from job-seeking to earning, and lifts the communities around them." />
            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <x-program-card :program="$program" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Campaigns --}}
    @if ($campaigns->isNotEmpty())
        <section aria-labelledby="campaigns-title" class="section bg-white">
            <div class="container-site">
                <x-section-heading id="campaigns-title" align="center" eyebrow="Current campaigns" title="Support a Cause Today"
                                   sub="Every contribution, big or small, goes straight into the work." />
                <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($campaigns as $campaign)
                        <x-campaign-card :campaign="$campaign" :show-amounts="false" />
                    @endforeach
                </div>
                <p class="mt-10 text-center">
                    <a href="{{ url('/campaigns') }}" class="font-semibold text-brand-green hover:underline">View all campaigns <span aria-hidden="true">→</span></a>
                </p>
            </div>
        </section>
    @endif

    {{-- 6. Why ANL + latest stories --}}
    <section aria-label="Why ANL and latest stories" class="section bg-cream">
        <div class="container-site grid gap-14 lg:grid-cols-2 lg:gap-20">
            <div>
                <x-section-heading eyebrow="Why ANL" title="Why 20,000 Ugandans Trust ANL" />
                <x-checklist class="mt-7" :items="[
                    'Born from the community, funded by the community',
                    'Free coaching for job-seekers',
                    'Results you can count: 1,800+ members employed',
                    'Persons with disabilities included by design',
                    'Present across Uganda through 18 community groups',
                ]" />
                <x-button href="{{ url('/donate') }}" icon="o-heart" class="mt-8">Donate Now</x-button>
            </div>

            <div class="lg:border-l lg:border-line lg:pl-16">
                <h2 class="sr-only">Latest stories</h2>
                <x-eyebrow>Latest events &amp; stories</x-eyebrow>
                <div class="mt-5 space-y-4">
                    @foreach ($stories as $story)
                        <x-story-card :story="$story" layout="row" />
                    @endforeach
                </div>
                <p class="mt-6">
                    <a href="{{ url('/stories') }}" class="font-semibold text-brand-green hover:underline">View all stories <span aria-hidden="true">→</span></a>
                </p>
            </div>
        </div>
    </section>

    {{-- 7. Volunteer banner --}}
    <section aria-labelledby="volunteer-title" class="section bg-white">
        <div class="container-site">
            <div class="overflow-hidden rounded-2xl bg-sand">
                <div class="grid gap-10 p-6 sm:p-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:gap-14 lg:p-12">
                    <div>
                        <x-section-heading id="volunteer-title" eyebrow="Get involved" title="Be the Reason / Someone Gets Hired." />
                        <p class="mt-5 max-w-lg">Volunteer at a training, mentor a job-seeker, share openings from your workplace or partner with us on a project.</p>

                        <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-4">
                            <x-button href="{{ url('/get-involved') }}">Explore Opportunities</x-button>
                            <p class="text-sm font-semibold text-brand-green">Every opportunity shared changes a life.</p>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-xl">
                        <x-img src="images/campaigns/childrens-home-donation-group.jpg"
                               alt="Volunteers and children with donated supplies at a children's home"
                               sizes="(min-width: 1024px) 520px, 100vw"
                               class="aspect-[4/3] w-full object-cover" />
                    </div>
                </div>

                <ul class="grid gap-4 border-t border-line p-6 sm:grid-cols-2 sm:p-8 lg:px-12 lg:pb-12 xl:grid-cols-4">
                    @foreach ([
                        ['icon' => 'user-group', 'title' => 'Join a group', 'text' => 'Get job alerts, coaching and support in one of our 18 WhatsApp groups.', 'href' => url('/get-involved').'#member'],
                        ['icon' => 'hand-raised', 'title' => 'Volunteer', 'text' => 'Help run trainings, outreach and events in your district.', 'href' => url('/get-involved').'#volunteer'],
                        ['icon' => 'academic-cap', 'title' => 'Become a mentor', 'text' => 'Guide a job-seeker through CVs, interviews and their first months on the job.', 'href' => url('/get-involved').'#mentor'],
                        ['icon' => 'briefcase', 'title' => 'Share an opening', 'text' => 'Employers, schools and clubs: share openings, host a training or co-fund a project.', 'href' => url('/get-involved').'#partner'],
                    ] as $item)
                        <x-card as="li" class="relative transition-colors hover:border-brand-green">
                            <a href="{{ $item['href'] }}" class="group flex h-full flex-col p-5">
                                <span class="flex items-start justify-between gap-3">
                                    <x-icon-tile :icon="$item['icon']" size="sm" />
                                    <x-heroicon-o-arrow-up-right class="mt-1 size-4 shrink-0 text-muted transition-colors group-hover:text-brand-green" aria-hidden="true" />
                                </span>
                                <h3 class="mt-4 font-sans text-[0.9375rem] font-semibold leading-snug">{{ $item['title'] }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $item['text'] }}</p>
                            </a>
                        </x-card>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection
