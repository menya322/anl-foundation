{{-- The 4 value cards (docs/CONTENT.md "Home → Value cards"), shared by Home and About. --}}
@php
    $values = [
        ['title' => 'Community-Funded', 'text' => 'Members who found work through ANL give back to fund our charity work.', 'icon' => 'hand-raised'],
        ['title' => 'Transparent', 'text' => 'We report openly on how every contribution is raised and used.', 'icon' => 'eye'],
        ['title' => 'Inclusive', 'text' => 'Young people and persons with disabilities are at the centre of what we do.', 'icon' => 'users'],
        ['title' => 'Proven Impact', 'text' => '1,800+ members now employed in the public and private sectors.', 'icon' => 'check-badge'],
    ];
@endphp

<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($values as $value)
        <x-card class="p-7">
            <x-icon-tile :icon="$value['icon']" />
            <h3 class="mt-6 text-xl">{{ $value['title'] }}</h3>
            <p class="mt-2.5 text-[0.9375rem] leading-relaxed text-muted">{{ $value['text'] }}</p>
        </x-card>
    @endforeach
</div>
