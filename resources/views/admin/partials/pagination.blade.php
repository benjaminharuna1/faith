@if ($paginator->hasPages())
    <div class="admin-pagination">
        <div>Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</div>
        <div class="pages">
            @if ($paginator->onFirstPage())
                <span class="page disabled">&laquo;</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" aria-label="Previous page">&laquo;</a>
            @endif

            @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                @if ($page == $paginator->currentPage())
                    <span class="page current">{{ $page }}</span>
                @elseif ($page == 1 || $page == $paginator->lastPage() || abs($page - $paginator->currentPage()) <= 2)
                    <a href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @elseif (abs($page - $paginator->currentPage()) == 3)
                    <span class="page disabled">&hellip;</span>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" aria-label="Next page">&raquo;</a>
            @else
                <span class="page disabled">&raquo;</span>
            @endif
        </div>
    </div>
@endif
