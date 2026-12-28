@if ($paginator->hasPages())
    <nav class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-outline-variant/40 pt-6 sm:flex-row" aria-label="Navigasi halaman">
        <p class="text-xs text-on-surface-variant sm:text-sm">
            Menampilkan {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="inline-flex cursor-not-allowed items-center gap-1 rounded border border-outline-variant/50 px-3 py-2 text-xs text-outline sm:text-sm" aria-disabled="true">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1 rounded border border-outline-variant/60 bg-surface-container-lowest px-3 py-2 text-xs font-medium text-on-surface transition-colors hover:border-primary hover:text-primary sm:text-sm">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    Sebelumnya
                </a>
            @endif

            @php
                $startPage = max(1, $paginator->currentPage() - 2);
                $endPage = min($paginator->lastPage(), $paginator->currentPage() + 2);
            @endphp

            @if ($startPage > 1)
                <a href="{{ $paginator->url(1) }}" class="inline-flex h-9 w-9 items-center justify-center rounded border border-outline-variant/60 bg-surface-container-lowest text-xs font-medium text-on-surface hover:border-primary hover:text-primary sm:text-sm">1</a>
                @if ($startPage > 2)
                    <span class="px-1 text-on-surface-variant">&hellip;</span>
                @endif
            @endif

            @for ($page = $startPage; $page <= $endPage; $page++)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="inline-flex h-9 w-9 items-center justify-center rounded bg-primary text-xs font-semibold text-on-primary sm:text-sm">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="inline-flex h-9 w-9 items-center justify-center rounded border border-outline-variant/60 bg-surface-container-lowest text-xs font-medium text-on-surface hover:border-primary hover:text-primary sm:text-sm">{{ $page }}</a>
                @endif
            @endfor

            @if ($endPage < $paginator->lastPage())
                @if ($endPage < $paginator->lastPage() - 1)
                    <span class="px-1 text-on-surface-variant">&hellip;</span>
                @endif
                <a href="{{ $paginator->url($paginator->lastPage()) }}" class="inline-flex h-9 w-9 items-center justify-center rounded border border-outline-variant/60 bg-surface-container-lowest text-xs font-medium text-on-surface hover:border-primary hover:text-primary sm:text-sm">{{ $paginator->lastPage() }}</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1 rounded border border-outline-variant/60 bg-surface-container-lowest px-3 py-2 text-xs font-medium text-on-surface transition-colors hover:border-primary hover:text-primary sm:text-sm">
                    Berikutnya
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <span class="inline-flex cursor-not-allowed items-center gap-1 rounded border border-outline-variant/50 px-3 py-2 text-xs text-outline sm:text-sm" aria-disabled="true">
                    Berikutnya
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
