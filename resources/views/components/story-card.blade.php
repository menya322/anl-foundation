{{-- Story card. layout="row" puts a small image beside the text (home right column); "stack" puts it on top. --}}
@props(['story', 'layout' => 'stack'])

@php $row = $layout === 'row'; @endphp

<x-card as="article" {{ $attributes->class(['group relative overflow-hidden transition-colors hover:border-brand-green',
                                            'flex gap-4 p-3 sm:gap-5' => $row, 'flex flex-col' => ! $row]) }}>
    @if ($story->image)
        <x-img :src="$story->image" alt="" :sizes="$row ? '160px' : '(min-width: 1024px) 400px, 100vw'"
               :class="$row ? 'aspect-square w-24 shrink-0 rounded-lg object-cover sm:w-32' : 'aspect-[16/10] w-full object-cover'" />
    @else
        <div @class(['bg-sand', 'aspect-square w-24 shrink-0 rounded-lg sm:w-32' => $row, 'aspect-[16/10] w-full' => ! $row]) aria-hidden="true"></div>
    @endif

    <div @class(['flex min-w-0 flex-col', 'py-1 pr-2' => $row, 'p-6' => ! $row])>
        <p class="text-sm text-muted">
            <time datetime="{{ $story->published_at?->toDateString() }}">{{ $story->published_at?->format('j M Y') }}</time>
            <span aria-hidden="true">·</span> {{ $story->category->label() }}
        </p>
        <h3 @class(['mt-1.5 leading-snug', 'text-lg line-clamp-2' => $row, 'text-xl' => ! $row])>{{ $story->title }}</h3>
        <a href="{{ route('stories.show', $story->slug) }}"
           class="mt-auto pt-2 text-sm font-semibold text-brand-green after:absolute after:inset-0 group-hover:underline">
            Read more <span aria-hidden="true">→</span><span class="sr-only">: {{ $story->title }}</span>
        </a>
    </div>
</x-card>
