@php
    $columns = [
        'Quick Links' => [
            'About' => url('/about'),
            'Programs' => url('/programs'),
            'Campaigns' => url('/campaigns'),
            'Events' => url('/events'),
            'Stories' => url('/stories'),
            'Contact' => url('/contact'),
        ],
        // Phase 2 swaps these for Program records from the database.
        'Our Programs' => collect([
            'Employment Support',
            'Youth Livelihoods & Enterprise',
            'Policy Advocacy',
            'Disability Inclusion',
            'Community Development',
            'Emergency Response',
        ])->mapWithKeys(fn ($title) => [$title => url('/programs/'.\Illuminate\Support\Str::slug($title))])->all(),
        'Support' => [
            'Donate' => url('/donate'),
            'Volunteer' => url('/get-involved#volunteer'),
            'Become a Mentor' => url('/get-involved#mentor'),
            'Partner With Us' => url('/get-involved#partner'),
            'Join a Community Group' => url('/get-involved#member'),
        ],
    ];

    $contact = array_filter([
        ['icon' => 'map-pin', 'text' => fact('address') ? fact('address').', '.fact('location') : fact('location')],
        ['icon' => 'phone', 'text' => fact('phone'), 'href' => fact('phone') ? 'tel:'.preg_replace('/[^+\d]/', '', fact('phone')) : null],
        ['icon' => 'envelope', 'text' => fact('email'), 'href' => fact('email') ? 'mailto:'.fact('email') : null],
        ['icon' => 'clock', 'text' => fact('hours')],
    ], fn ($row) => $row['text']);

    $socials = array_filter(config('anl.socials', []));
    $socialLabels = ['linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'x' => 'X', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'];
@endphp

<footer class="bg-brand-green-dark text-white/80" aria-labelledby="footer-title">
    <h2 id="footer-title" class="sr-only">Site footer</h2>

    <div class="container-site grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8 lg:py-20">
        <div class="sm:col-span-2 lg:col-span-3 lg:pr-6">
            <a href="{{ url('/') }}" class="inline-block rounded-2xl bg-white p-2" aria-label="{{ config('anl.name') }}: home">
                <x-logo :size="64" class="size-16" />
            </a>
            <p class="mt-5 max-w-sm">Empowering youth and communities across Uganda through jobs, skills and support since 2019.</p>

            @if ($socials)
                {{-- Text links: Heroicons has no brand icons and the design allows one icon set. --}}
                <ul class="mt-6 flex flex-wrap gap-x-5 gap-y-2" aria-label="Social media">
                    @foreach ($socials as $network => $link)
                        <li>
                            <a href="{{ $link }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1.5 font-semibold text-white hover:underline">
                                {{ $socialLabels[$network] ?? ucfirst($network) }}
                                <x-heroicon-o-arrow-top-right-on-square class="size-4" aria-hidden="true" />
                                <span class="sr-only">(opens in a new tab)</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @foreach ($columns as $heading => $links)
            <nav aria-label="{{ $heading }}" @class(['lg:col-span-2' => $heading !== 'Our Programs', 'lg:col-span-3' => $heading === 'Our Programs'])>
                <h3 class="font-sans text-base font-semibold text-white">{{ $heading }}</h3>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($links as $label => $href)
                        <li><a href="{{ $href }}" class="transition-colors hover:text-white hover:underline">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach

        <div class="lg:col-span-2">
            <h3 class="font-sans text-base font-semibold text-white">Contact</h3>
            <ul class="mt-4 space-y-3">
                @foreach ($contact as $row)
                    <li class="flex gap-2.5">
                        <x-dynamic-component :component="'heroicon-o-'.$row['icon']" class="mt-1 size-5 shrink-0 text-brand-orange" aria-hidden="true" />
                        @if (! empty($row['href']))
                            <a href="{{ $row['href'] }}" class="break-words hover:text-white hover:underline">{{ $row['text'] }}</a>
                        @else
                            <span>{{ $row['text'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-site flex flex-col gap-3 py-6 text-sm sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ config('anl.name') }}. All rights reserved.</p>
            <ul class="flex gap-5">
                <li><a href="{{ url('/privacy') }}" class="hover:text-white hover:underline">Privacy Policy</a></li>
                <li><a href="{{ url('/terms') }}" class="hover:text-white hover:underline">Terms of Use</a></li>
            </ul>
        </div>
    </div>
</footer>
