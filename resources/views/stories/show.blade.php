{{-- Story detail. Body is Markdown rendered with HTML escaped (Story::body_html). --}}
@extends('layouts.app')

@section('title', $story->title)
@section('description', $story->excerpt)
@if ($story->image)
    @section('og_image', $story->image)
@endif

@section('content')
    <x-page-header :title="$story->title" :crumbs="['Stories' => route('stories.index')]"
                   :image="$story->image_url" imageAlt="">
        <p class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-muted">
            <a href="{{ route('stories.index', ['category' => $story->category->value]) }}" class="eyebrow hover:underline">{{ $story->category->label() }}</a>
            <span aria-hidden="true">·</span>
            <time datetime="{{ $story->published_at->toDateString() }}">{{ $story->published_at->format('j F Y') }}</time>
            <span aria-hidden="true">·</span>
            <span>{{ $story->reading_time }} min read</span>
        </p>
    </x-page-header>

    <article class="bg-white pb-20 pt-12 lg:pb-28 lg:pt-16">
        <div class="container-site max-w-3xl">
            <p class="font-serif text-2xl leading-snug">{{ $story->excerpt }}</p>
            <div class="rich-text mt-8 text-lg">{!! $story->body_html !!}</div>

            <x-share-links :url="route('stories.show', $story->slug)" :title="$story->title" class="mt-12 border-t border-line pt-8" />
        </div>
    </article>

    @if (count($related) > 0)
        <section aria-labelledby="related-title" class="section bg-cream">
            <div class="container-site">
                <x-section-heading id="related-title" title="Related Stories" />
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-story-card :story="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner title="Your gift helps us"
                  text="Your gift helps a young Ugandan gain skills, find work and build a future, and strengthens the communities around them."
                  :class="count($related) === 0 ? '' : 'pt-20 lg:pt-28'">
        <x-button href="{{ route('donate') }}" variant="donate" icon="o-heart" size="lg" pill>Donate</x-button>
    </x-cta-banner>
@endsection
