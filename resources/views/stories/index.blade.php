{{-- Stories index. Copy: docs/CONTENT.md "Stories". --}}
@extends('layouts.app')

@section('title', $category ? $category->pluralLabel().' · Stories' : 'Stories')
@section('description', 'News, success stories and updates from the ANL Foundation community across Uganda.')

@php
    $chips = [['label' => 'All', 'href' => route('stories.index'), 'active' => ! $category]];
    foreach (\App\Enums\StoryCategory::cases() as $case) {
        $chips[] = ['label' => $case->pluralLabel(), 'href' => route('stories.index', ['category' => $case->value]), 'active' => $category === $case];
    }
@endphp

@section('content')
    <x-page-header title="Stories"
                   subline="News, success stories and updates from our community."
                   image="images/events/forest-gathering-picnic-tables.jpg"
                   imageAlt="Young women talking at picnic tables in a forest" />

    <section aria-labelledby="list-title" class="section bg-white">
        <div class="container-site">
            <h2 id="list-title" class="sr-only">{{ $category ? $category->pluralLabel() : 'All stories' }}</h2>

            <x-filter-links label="Story categories" :items="$chips" />

            @if ($stories->isEmpty())
                <div class="mt-10 flex flex-col items-start gap-5 rounded-2xl border border-line bg-cream p-8 sm:flex-row sm:items-center">
                    <x-icon-tile icon="newspaper" tone="white" />
                    <p class="text-lg">No stories in this category yet.</p>
                </div>
            @else
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($stories as $story)
                        <x-story-card :story="$story" />
                    @endforeach
                </div>
                {{ $stories->links() }}
            @endif
        </div>
    </section>
@endsection
