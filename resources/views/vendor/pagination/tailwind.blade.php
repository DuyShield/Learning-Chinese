@if ($paginator->hasPages())
    <nav class="app-pagination" role="navigation" aria-label="Phân trang">
        <p class="app-pagination-summary">
            Hiển thị
            <strong>{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}</strong>
            trên <strong>{{ $paginator->total() }}</strong> kết quả
        </p>

        <div class="app-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="app-pagination-control is-disabled" aria-disabled="true" aria-label="Trang trước">
                    <span aria-hidden="true">‹</span>
                    <span class="app-pagination-control-text">Trước</span>
                </span>
            @else
                <a class="app-pagination-control" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Trang trước">
                    <span aria-hidden="true">‹</span>
                    <span class="app-pagination-control-text">Trước</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="app-pagination-ellipsis" aria-hidden="true">{{ $element }}</span>
                @elseif (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="app-pagination-page is-current" aria-current="page" aria-label="Trang {{ $page }}">{{ $page }}</span>
                        @else
                            <a class="app-pagination-page" href="{{ $url }}" aria-label="Tới trang {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="app-pagination-control" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Trang sau">
                    <span class="app-pagination-control-text">Sau</span>
                    <span aria-hidden="true">›</span>
                </a>
            @else
                <span class="app-pagination-control is-disabled" aria-disabled="true" aria-label="Trang sau">
                    <span class="app-pagination-control-text">Sau</span>
                    <span aria-hidden="true">›</span>
                </span>
            @endif
        </div>
    </nav>
@endif
