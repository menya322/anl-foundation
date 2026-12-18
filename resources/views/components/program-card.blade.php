{{-- Program card. $program is a static array (App\Support\Programs); withImage adds the photo on top. --}}
@props(['program', 'withImage' => false])

<x-card as="article" {{ $attributes->class('group relative flex flex-col overflow-hidden transition-colors hover:border-brand-green') }}>
    @if ($withImage)
        @if ($program['image'])
            <x-img :src="$program['image']" alt="" sizes="(min-width: 1024px) 400px, (min-width: 768px) 50vw, 100vw"
                   class="aspect-[16/10] w-full object-cover" />
        @else
            <div class="aspect-[16/10] w-full bg-sand" aria-hidden="true"></div>
        @endif
    @endif

    <div @class(['flex flex-1 flex-col p-7', 'pt-0' => $withImage])>
        <x-icon-tile :icon="$program['icon']" :class="$withImage ? 'relative -mt-7 ring-4 ring-white' : ''" />
        <h3 class="mt-6">{{ $program['title'] }}</h3>
        <p class="mt-3 line-clamp-2 text-muted">{{ $program['excerpt'] }}</p>
        <a href="{{ route('programs.show', $program['slug']) }}"
           class="mt-auto flex items-center justify-between gap-3 pt-6 font-semibold text-brand-green after:absolute after:inset-0 after:rounded-2xl group-hover:underline">
            <span>Learn more<span class="sr-only"> about {{ $program['title'] }}</span></span>
            <x-heroicon-o-arrow-right class="size-4 shrink-0" aria-hidden="true" />
        </a>
    </div>
</x-card>
