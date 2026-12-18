{{-- Campaign card. $campaign is a static array (App\Support\Campaigns). --}}
@props(['campaign', 'detailed' => false, 'showAmounts' => true])

<x-card as="article" {{ $attributes->class('flex flex-col overflow-hidden transition-colors hover:border-brand-green') }}>
    @if ($campaign['image'])
        <x-img :src="$campaign['image']" alt="" sizes="(min-width: 1024px) 400px, (min-width: 768px) 50vw, 100vw"
               class="aspect-[4/3] w-full object-cover" />
    @else
        <div class="aspect-[4/3] w-full bg-sand" aria-hidden="true"></div>
    @endif

    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-xl">
            <a href="{{ route('campaigns.show', $campaign['slug']) }}" class="hover:text-brand-green hover:underline">{{ $campaign['title'] }}</a>
        </h3>

        @if ($detailed)
            <p class="mt-3 text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($campaign['body']), 260) }}</p>
        @endif

        <div class="mt-auto pt-6">
            @unless ($detailed)
                @if ($showAmounts)
                    <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1 text-sm">
                        <p><span class="text-muted">Raised</span> <strong class="font-semibold">{{ ugx($campaign['raised_amount']) }}</strong></p>
                        <p><span class="text-muted">Goal</span> <strong class="font-semibold">{{ ugx($campaign['goal_amount']) }}</strong></p>
                    </div>
                @endif
                <div class="flex items-center gap-3">
                    <x-progress :percent="$campaign['percent']" :label="$campaign['title'].' funding progress'" class="flex-1" />
                    @if ($showAmounts)
                        <span class="text-sm font-semibold text-brand-green">{{ $campaign['percent'] }}%</span>
                    @endif
                </div>
                <x-button href="{{ url('/donate?campaign='.$campaign['slug']) }}" variant="donate" size="sm" icon="o-heart" class="mt-5">
                    Donate<span class="sr-only"> to {{ $campaign['title'] }}</span>
                </x-button>
            @endunless
        </div>
    </div>
</x-card>
