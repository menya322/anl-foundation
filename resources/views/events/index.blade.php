{{-- Events index. Copy: docs/CONTENT.md "Events". --}}
@extends('layouts.app')

@section('title', $when === 'past' ? 'Past Events' : 'Events')
@section('description', 'Trainings, career clinics and community outreach from ANL Foundation. Come and join us.')

@section('content')
    <x-page-header title="Events"
                   subline="Trainings, career clinics and community outreach. Come and join us."
                   image="images/programs/secondary-school-talk.jpg"
                   imageAlt="A speaker talking to secondary school students in a hall" />

    <section aria-labelledby="list-title" class="section bg-white">
        <div class="container-site">
            <h2 id="list-title" class="sr-only">{{ $when === 'past' ? 'Past events' : 'Upcoming events' }}</h2>

            <x-filter-links label="Event dates" :items="[
                ['label' => 'Upcoming', 'href' => route('events.index'), 'active' => $when === 'upcoming'],
                ['label' => 'Past', 'href' => route('events.index', ['when' => 'past']), 'active' => $when === 'past'],
            ]" />

            @if ($events->isEmpty())
                <div class="mt-10 flex flex-col items-start gap-5 rounded-2xl border border-line bg-cream p-8 sm:flex-row sm:items-center">
                    <x-icon-tile icon="calendar-days" tone="white" />
                    <p class="max-w-xl text-lg">
                        @if ($when === 'past')
                            No past events yet.
                        @else
                            No upcoming events right now. Check back soon or
                            <a href="{{ url('/get-involved#member') }}" class="font-semibold text-brand-green underline">join a community group</a> for updates.
                        @endif
                    </p>
                </div>
            @else
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($events as $event)
                        <x-event-card :event="$event" />
                    @endforeach
                </div>
                {{ $events->links() }}
            @endif
        </div>
    </section>
@endsection
