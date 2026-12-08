@if ($paginator->total() > 0)
    <div class="px-5 sm:px-6 py-3.5 border-t border-beige-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <p class="text-ink-secondary tabular-nums">
            Menampilkan <span class="font-semibold text-coffee-950">{{ $paginator->firstItem() }}</span>&ndash;<span class="font-semibold text-coffee-950">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-coffee-950">{{ $paginator->total() }}</span> data
        </p>

        <nav aria-label="Navigasi halaman tabel" class="flex items-center flex-wrap gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"
                      class="min-h-11 px-3.5 rounded-input bg-cream-100 border border-beige-200 text-ink-secondary/60 inline-flex items-center justify-center font-medium cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   rel="prev"
                   class="min-h-11 px-3.5 rounded-input bg-surface border border-beige-200 text-coffee-950 hover:bg-cream-100 inline-flex items-center justify-center font-medium transition-colors">
                    Sebelumnya
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="min-h-11 px-2 inline-flex items-center justify-center text-ink-secondary">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-h-11 min-w-11 px-3 rounded-input bg-coffee-800 border border-coffee-800 text-surface inline-flex items-center justify-center font-semibold tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="min-h-11 min-w-11 px-3 rounded-input bg-surface border border-beige-200 text-coffee-950 hover:bg-cream-100 inline-flex items-center justify-center font-medium tabular-nums transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   rel="next"
                   class="min-h-11 px-3.5 rounded-input bg-surface border border-beige-200 text-coffee-950 hover:bg-cream-100 inline-flex items-center justify-center font-medium transition-colors">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true"
                      class="min-h-11 px-3.5 rounded-input bg-cream-100 border border-beige-200 text-ink-secondary/60 inline-flex items-center justify-center font-medium cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </nav>
    </div>
@endif
