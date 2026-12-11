{{-- Sand call-to-action banner: title (+ optional text) with action buttons in the slot. --}}
@props(['title', 'text' => null, 'id' => 'cta-title'])

<section aria-labelledby="{{ $id }}" {{ $attributes->class('bg-white pb-20 lg:pb-28') }}>
    <div class="container-site">
        <div class="flex flex-col items-start gap-6 rounded-2xl bg-sand p-8 sm:p-12 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-xl">
                <h2 id="{{ $id }}">{{ $title }}</h2>
                @if ($text)
                    <p class="mt-4">{{ $text }}</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-3">{{ $slot }}</div>
        </div>
    </div>
</section>
