{{-- Programs index. Copy: docs/CONTENT.md "Programs". --}}
@extends('layouts.app')

@section('title', 'Our Programs')
@section('description', 'Six focus areas, one goal: dignified work and stronger communities. Employment support, youth enterprise, policy advocacy, disability inclusion, community development and emergency response.')

@section('content')
    <x-page-header title="Our Programs"
                   subline="Six focus areas, one goal: dignified work and stronger communities."
                   image="images/programs/school-hall-career-talk.jpg"
                   imageAlt="Students listening to a career talk in a school hall" />

    <section aria-labelledby="list-title" class="section bg-white">
        <h2 id="list-title" class="sr-only">All programs</h2>
        <div class="container-site grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($programs as $program)
                <x-program-card :program="$program" with-image />
            @endforeach
        </div>
    </section>
@endsection
