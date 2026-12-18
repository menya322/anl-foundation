{{-- About. Copy: docs/CONTENT.md "About". --}}
@extends('layouts.app')

@section('title', 'About Us')
@section('description', 'ANL Foundation is a Ugandan NGO based in Wakiso: a community of 20,000+ members that helps its own get to work, and then gives back.')

@section('content')
    <x-page-header title="About ANL Foundation"
                   subline="A community that helps its own get to work, and then gives back."
                   image="images/events/speaker-under-tent-gathering.jpg"
                   imageAlt="A man addressing a community gathering under a tent" />

    {{-- Intro --}}
    <section aria-labelledby="intro-title" class="section bg-white">
        <div class="container-site">
            <h2 id="intro-title" class="sr-only">Our story</h2>
            <div class="grid gap-8 text-lg lg:grid-cols-2 lg:gap-16">
                <p class="reveal text-lg lg:text-xl lg:leading-relaxed" x-data x-intersect.once="$el.classList.add('is-visible')">
                    ANL Foundation is a Ugandan NGO based in Wakiso. It began in June 2019, when Abdul Noor Luttamaguzi started a WhatsApp group of 250 people. He shared job adverts there and coached members on CVs, cover letters, aptitude tests and interviews, for free. Members who got jobs chose to give back, and that spirit still powers everything we do.
                </p>
                <p class="reveal" x-data x-intersect.once="$el.classList.add('is-visible')">
                    Today, more than 20,000 members in 18 WhatsApp groups across Uganda share opportunities, skills and support, and pool resources for our charity work.
                </p>
            </div>

            {{-- Mosaic: one large frame with two stacked frames. Wrappers align the images in the grid. --}}
            <div class="mt-10 grid gap-4 sm:h-[380px] sm:grid-cols-3 sm:grid-rows-2 lg:h-[480px]">
                <div class="aspect-[4/3] overflow-hidden rounded-2xl sm:col-span-2 sm:row-span-2 sm:aspect-auto">
                    <x-img src="images/about/community-group-photo-courtyard.jpg"
                           alt="A large community group gathered for a photo"
                           class="size-full object-cover"
                           sizes="(min-width: 640px) 66vw, 100vw" />
                </div>
                <div class="aspect-[4/3] overflow-hidden rounded-2xl sm:aspect-auto">
                    <x-img src="images/about/team-at-thumbs-up-uganda-wall.jpg"
                           alt="ANL volunteers at a school wall painted Thumbs Up Uganda"
                           class="size-full object-cover"
                           sizes="(min-width: 640px) 33vw, 100vw" />
                </div>
                <div class="aspect-[4/3] overflow-hidden rounded-2xl sm:aspect-auto">
                    <x-img src="images/about/rotary-evening-group-photo.jpg"
                           alt="ANL team and Rotary members at an evening event"
                           class="size-full object-cover"
                           sizes="(min-width: 640px) 33vw, 100vw" />
                </div>
            </div>
        </div>
    </section>

    {{-- Timeline --}}
    <section aria-labelledby="timeline-title" class="section bg-cream">
        <div class="container-site">
            <x-section-heading id="timeline-title" align="center" title="Timeline" />
            <div class="reveal mt-12 overflow-hidden rounded-2xl" x-data x-intersect.once="$el.classList.add('is-visible')">
                <x-img src="images/events/forest-meeting-speaker.jpg"
                       alt="A speaker addressing members at an outdoor forest meeting"
                       class="aspect-[2/1] w-full object-cover object-[50%_55%] lg:aspect-[21/8]"
                       sizes="(min-width: 1280px) 1240px, 100vw" />
            </div>
            <div class="mt-12 lg:mt-16">
                <x-timeline ring="ring-cream" :items="[
                    ['label' => 'June 2019', 'title' => 'It starts with one group.', 'text' => '250 members. Job adverts and free coaching on CVs, cover letters, aptitude tests and interviews.'],
                    ['title' => 'Giving back.', 'text' => 'Members who land jobs start giving back, and the group\'s charity work begins.'],
                    ['title' => 'Growing across Uganda.', 'text' => 'The community grows to 18 WhatsApp groups and 20,000 members.'],
                    ['title' => 'Today.', 'text' => '1,800+ members employed. 2 hospitals, 2 children\'s homes and 2 schools supported. Trainings in secondary schools and in Rotary and Rotaract clubs.'],
                ]" />
            </div>
        </div>
    </section>

    {{-- Founder --}}
    <section aria-label="Founder" class="section bg-white">
        <div class="container-site max-w-5xl">
            <x-founder-card :name="config('anl.founder')" role="Founder"
                            :photo="config('anl.founder_photo')" :quote="config('anl.founder_quote')">
                <p>“ANL” stands for Abdul Noor Luttamaguzi. In 2019 he began sharing job adverts and coaching job-seekers for free in a single WhatsApp group. His one condition was simple: once you get a job, help the next person. That idea grew into ANL Foundation.</p>
            </x-founder-card>
        </div>
    </section>

    {{-- Mission and vision [DRAFT] --}}
    <section aria-labelledby="mission-title" class="section bg-cream">
        <div class="container-site">
            <x-section-heading id="mission-title" align="center" title="Mission and Vision" />
            <div class="mt-12 grid gap-6 md:grid-cols-2">
                <x-card class="p-8">
                    <x-icon-tile icon="flag" />
                    <h3 class="mt-6 text-2xl">Mission</h3>
                    <p class="mt-3">To empower young people and communities across Uganda with the skills, opportunities and support they need to earn a decent living and give back.</p>
                </x-card>
                <x-card class="p-8">
                    <x-icon-tile icon="eye" />
                    <h3 class="mt-6 text-2xl">Vision</h3>
                    <p class="mt-3">A Uganda where every young person, including persons with disabilities, has a fair chance to work, grow and thrive.</p>
                </x-card>
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section aria-labelledby="values-title" class="section bg-white">
        <div class="container-site">
            <x-section-heading id="values-title" align="center" title="Our Values" />
            <div class="mt-12">@include('partials.value-cards')</div>
        </div>
    </section>

    {{-- What we do --}}
    <section aria-labelledby="what-title" class="section bg-cream">
        <div class="container-site">
            <x-section-heading id="what-title" align="center" title="What We Do" />
            <div class="mt-12 grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,420px)]">
                <ol class="space-y-4">
                @foreach ($programs as $program)
                    <li>
                        <a href="{{ route('programs.show', $program['slug']) }}"
                           class="group flex items-start gap-5 rounded-2xl border border-line bg-white p-5 shadow-card transition-colors hover:border-brand-green sm:items-center sm:p-6">
                            <span class="font-serif text-3xl leading-none text-brand-orange-dark" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-serif text-xl text-ink group-hover:text-brand-green">{{ $program['title'] }}</span>
                                <span class="mt-1 block text-muted">{{ $program['excerpt'] }}</span>
                            </span>
                            <x-heroicon-o-arrow-right class="mt-1 size-5 shrink-0 text-brand-green sm:mt-0" aria-hidden="true" />
                        </a>
                    </li>
                @endforeach
                </ol>
                <div class="hidden lg:sticky lg:top-8 lg:block">
                    <x-img src="images/programs/employment-coaching-session.jpg"
                       alt="Job-seekers in a small coaching session"
                       class="aspect-[3/4] w-full rounded-2xl object-cover"
                       sizes="420px" />
                </div>
            </div>

        </div>
    </section>

    {{-- Impact --}}
    <section aria-label="Impact" class="section bg-white">
        <div class="container-site">
            @include('partials.stats-strip')
        </div>
    </section>

    {{-- CTA banner --}}
    <x-cta-banner title="Join 20,000 members making a difference">
        <x-button href="{{ url('/get-involved') }}" size="lg">Get Involved</x-button>
        <x-button href="{{ route('donate') }}" variant="donate" icon="o-heart" size="lg" pill>Donate</x-button>
    </x-cta-banner>
@endsection
