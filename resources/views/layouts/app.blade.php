<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>document.documentElement.classList.add('js')</script>

    @php
        $siteName = config('anl.name');
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle !== '' ? "{$pageTitle} · {$siteName}" : "{$siteName} · ".config('anl.tagline');
        $description = trim($__env->yieldContent('description')) ?: config('anl.tagline');
        $ogImage = asset(trim($__env->yieldContent('og_image')) ?: 'images/hero/hero-childrens-home-donation-group.jpg');
    @endphp

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo/anl-logo.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|dm-serif-display:400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-cream text-ink">
    <a href="#main"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-brand-green focus:px-4 focus:py-2 focus:text-white">
        Skip to main content
    </a>

    @include('partials.header')

    <main id="main" tabindex="-1" class="focus:outline-none">
        @yield('content')
    </main>

    @include('partials.newsletter')
    @include('partials.footer')
    @include('partials.floating-donate')

    @stack('scripts')
</body>
</html>
