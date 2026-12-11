{{-- Server-side filter links (Events tabs, Story category chips). $items = [['label' => '', 'href' => '', 'active' => bool], ...] --}}
@props(['items', 'label'])

<nav aria-label="{{ $label }}" {{ $attributes }}>
    <ul class="flex flex-wrap gap-2">
        @foreach ($items as $item)
            <li>
                <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                   @class(['inline-flex items-center rounded-lg border px-4 py-2 text-sm font-semibold transition-colors',
                           'border-brand-green bg-brand-green text-white' => $item['active'],
                           'border-line bg-white text-ink hover:border-brand-green hover:text-brand-green' => ! $item['active']])>
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
