{{-- On-brand pagination (set as default in AppServiceProvider). --}}
@if ($paginator->hasPages())
    @php
        $base = 'inline-flex min-w-11 items-center justify-center rounded-lg border px-3.5 py-2.5 text-sm font-semibold transition-colors';
        $idle = 'border-line bg-white text-ink hover:border-brand-green hover:text-brand-green';
        $off = 'border-line bg-white text-muted opacity-60';
    @endphp
    <nav role="navigation" aria-label="Pagination" class="mt-14 flex flex-wrap items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="{{ $base }} {{ $off }}" aria-disabled="true"><x-heroicon-o-chevron-left class="size-4" aria-hidden="true" /><span class="sr-only">Previous page</span></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $base }} {{ $idle }}"><x-heroicon-o-chevron-left class="size-4" aria-hidden="true" /><span class="sr-only">Previous page</span></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="{{ $base }} border-transparent text-muted" aria-disabled="true">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="{{ $base }} border-brand-green bg-brand-green text-white" aria-current="page"><span class="sr-only">Page </span>{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="{{ $base }} {{ $idle }}"><span class="sr-only">Page </span>{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $base }} {{ $idle }}"><x-heroicon-o-chevron-right class="size-4" aria-hidden="true" /><span class="sr-only">Next page</span></a>
        @else
            <span class="{{ $base }} {{ $off }}" aria-disabled="true"><x-heroicon-o-chevron-right class="size-4" aria-hidden="true" /><span class="sr-only">Next page</span></span>
        @endif
    </nav>
@endif
