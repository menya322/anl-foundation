{{-- Temporary stub so the layout can be checked. Copy: docs/CONTENT.md "Hero". Phase 3 builds the real home page. --}}
@extends('layouts.app')

@section('content')
    <section class="section relative overflow-hidden">
        <div class="dot-pattern absolute inset-0" aria-hidden="true"></div>
        <div class="container-site relative">
            <h1>Empowering Youth.<br>Creating <span class="text-brand-orange">Jobs.</span><br>Transforming Communities.</h1>
            <p class="mt-5 max-w-xl text-muted">What began in 2019 as one WhatsApp group sharing job adverts is now a community of 20,000+ Ugandans helping each other find work, build skills and give back.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-button href="{{ url('/donate') }}" icon="o-heart">Donate Now</x-button>
                <x-button href="{{ url('/programs') }}" variant="white" icon="o-play-circle">Explore Our Work</x-button>
            </div>
            <div class="h-[60vh]" aria-hidden="true"></div>
        </div>
    </section>
@endsection
