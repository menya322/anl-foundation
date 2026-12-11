@php
    // Paths follow CLAUDE.md §4; swap to route() as each page lands.
    $nav = [
        ['label' => 'Home', 'href' => url('/'), 'active' => request()->is('/')],
        ['label' => 'About', 'href' => url('/about'), 'active' => request()->is('about')],
        ['label' => 'Programs', 'href' => url('/programs'), 'active' => request()->is('programs*')],
        ['label' => 'Campaigns', 'href' => url('/campaigns'), 'active' => request()->is('campaigns*')],
        ['label' => 'Events & Stories', 'active' => request()->is('events*', 'stories*'), 'children' => [
            ['label' => 'Events', 'href' => url('/events'), 'active' => request()->is('events*'), 'icon' => 'calendar-days'],
            ['label' => 'Stories', 'href' => url('/stories'), 'active' => request()->is('stories*'), 'icon' => 'newspaper'],
        ]],
        ['label' => 'Gallery', 'href' => url('/gallery'), 'active' => request()->is('gallery*')],
        ['label' => 'Get Involved', 'href' => url('/get-involved'), 'active' => request()->is('get-involved')],
        ['label' => 'Contact', 'href' => url('/contact'), 'active' => request()->is('contact')],
    ];
    $phone = fact('phone');
@endphp

<header x-data="siteHeader" @scroll.window.passive="onScroll()" @keydown.escape.window="closeDrawer(); dropdown = false"
        class="sticky top-0 z-40 bg-cream"
        :class="scrolled ? 'shadow-card' : ''">
    <div class="container-site flex h-20 items-center justify-between gap-4">
        <a href="{{ url('/') }}" class="flex items-center" aria-label="{{ config('anl.name') }}: home">
            <x-logo :size="56" class="size-14" />
        </a>

        {{-- Desktop nav --}}
        <nav aria-label="Main" class="hidden lg:block">
            <ul class="flex items-center gap-1 xl:gap-2">
                @foreach ($nav as $item)
                    @isset($item['children'])
                        <li class="relative" @click.outside="dropdown = false">
                            <button type="button" @click="dropdown = !dropdown" :aria-expanded="dropdown.toString()"
                                    aria-controls="nav-dropdown"
                                    @class(['relative flex items-center gap-1 rounded-lg px-3 py-2 text-[0.9375rem] font-medium transition-colors hover:text-brand-green',
                                            'text-brand-green after:absolute after:inset-x-3 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-brand-orange' => $item['active']])>
                                {{ $item['label'] }}
                                <x-heroicon-o-chevron-down class="size-4" ::class="dropdown && 'rotate-180'" aria-hidden="true" />
                            </button>
                            <ul id="nav-dropdown" x-show="dropdown" x-cloak
                                class="absolute left-0 top-full mt-2 w-52 rounded-2xl border border-line bg-white p-2 shadow-card">
                                @foreach ($item['children'] as $child)
                                    <li>
                                        <a href="{{ $child['href'] }}" @if ($child['active']) aria-current="page" @endif
                                           @class(['flex items-center gap-3 rounded-lg px-3 py-2.5 text-[0.9375rem] font-medium hover:bg-sand',
                                                   'bg-sand text-brand-green' => $child['active']])>
                                            <x-dynamic-component :component="'heroicon-o-'.$child['icon']" class="size-5 text-brand-orange-dark" aria-hidden="true" />
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li>
                            <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                               @class(['relative rounded-lg px-3 py-2 text-[0.9375rem] font-medium transition-colors hover:text-brand-green',
                                       'text-brand-green after:absolute after:inset-x-3 after:-bottom-0.5 after:h-0.5 after:rounded-full after:bg-brand-orange' => $item['active']])>
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endisset
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-3">
            @if ($phone)
                <a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}" class="hidden items-center gap-2 text-sm font-semibold xl:flex">
                    <span class="grid size-9 place-items-center rounded-full bg-sand text-brand-orange">
                        <x-heroicon-o-phone class="size-4" aria-hidden="true" />
                    </span>
                    {{ $phone }}
                </a>
            @endif

            <x-button href="{{ url('/donate') }}" variant="donate" icon="o-heart" pill size="sm" class="sm:px-5 sm:py-2.5">
                Donate
            </x-button>

            <button type="button" x-ref="burger" @click="openDrawer()" :aria-expanded="drawer.toString()" aria-controls="mobile-drawer"
                    class="grid size-11 place-items-center rounded-lg border border-line bg-white lg:hidden">
                <x-heroicon-o-bars-3 class="size-6" aria-hidden="true" />
                <span class="sr-only">Open menu</span>
            </button>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div x-show="drawer" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div x-show="drawer" class="absolute inset-0 bg-ink/50" @click="closeDrawer()" aria-hidden="true"></div>

        <div id="mobile-drawer" x-ref="drawer" role="dialog" aria-modal="true" aria-label="Menu"
             @keydown.tab="trapFocus($event)"
             x-show="drawer"
             x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
             class="absolute inset-y-0 right-0 flex w-[85%] max-w-sm flex-col overflow-y-auto bg-cream shadow-card">
            <div class="flex h-20 items-center justify-between border-b border-line px-5">
                <x-logo :size="48" class="size-12" />
                <button type="button" @click="closeDrawer()" class="grid size-11 place-items-center rounded-lg border border-line bg-white">
                    <x-heroicon-o-x-mark class="size-6" aria-hidden="true" />
                    <span class="sr-only">Close menu</span>
                </button>
            </div>

            <nav aria-label="Mobile" class="flex-1 px-3 py-4">
                <ul class="space-y-1">
                    @foreach ($nav as $item)
                        @isset($item['children'])
                            <li x-data="{ open: {{ $item['active'] ? 'true' : 'false' }} }">
                                <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                        class="flex w-full items-center justify-between rounded-lg px-4 py-3 text-lg font-medium hover:bg-sand">
                                    {{ $item['label'] }}
                                    <x-heroicon-o-chevron-down class="size-5" ::class="open && 'rotate-180'" aria-hidden="true" />
                                </button>
                                <ul x-show="open" x-collapse class="ml-4 border-l-2 border-line pl-2">
                                    @foreach ($item['children'] as $child)
                                        <li>
                                            <a href="{{ $child['href'] }}" @if ($child['active']) aria-current="page" @endif
                                               @class(['block rounded-lg px-4 py-2.5 font-medium hover:bg-sand', 'bg-sand text-brand-green' => $child['active']])>
                                                {{ $child['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li>
                                <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                                   @class(['block rounded-lg px-4 py-3 text-lg font-medium hover:bg-sand', 'bg-sand text-brand-green' => $item['active']])>
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endisset
                    @endforeach
                </ul>
            </nav>

            <div class="space-y-3 border-t border-line p-5">
                @if ($phone)
                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}" class="flex items-center gap-2 font-semibold">
                        <x-heroicon-o-phone class="size-5 text-brand-orange" aria-hidden="true" /> {{ $phone }}
                    </a>
                @endif
                <x-button href="{{ url('/donate') }}" variant="donate" icon="o-heart" pill class="w-full">Donate Now</x-button>
            </div>
        </div>
    </div>
</header>
