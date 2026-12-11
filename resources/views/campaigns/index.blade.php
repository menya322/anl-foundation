{{-- Campaigns index. Copy: docs/CONTENT.md "Campaigns". --}}
@extends('layouts.app')

@section('title', 'Our Campaigns')
@section('description', 'Choose a cause and see exactly how close we are to the goal. Support ANL Foundation campaigns for jobs, disability inclusion, children’s homes and emergency relief.')

@section('content')
    <x-page-header title="Our Campaigns"
                   subline="Choose a cause and see exactly how close we are to the goal."
                   image="images/campaigns/food-distribution-crowd.jpg"
                   imageAlt="People collecting bags of food at a distribution" />

    <section aria-labelledby="list-title" class="section bg-white">
        <div class="container-site">
            <h2 id="list-title" class="sr-only">All campaigns</h2>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($campaigns as $campaign)
                    <x-campaign-card :campaign="$campaign" detailed />
                @endforeach
            </div>
            {{ $campaigns->links() }}
        </div>
    </section>
@endsection
