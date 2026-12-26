@props(['paginator'])

@if($paginator->hasPages())
    <nav class="gb-pagination" aria-label="Navigasi halaman">
        <div class="gb-label-sm">
            Menampilkan <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> dari <strong>{{ $paginator->total() }}</strong> data
        </div>
        <div class="gb-page-links">
            @if($paginator->onFirstPage())
                <span class="gb-btn gb-btn-xs is-disabled">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="gb-btn gb-btn-outline gb-btn-xs">Sebelumnya</a>
            @endif

            @foreach($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if($page == $paginator->currentPage())
                    <span class="gb-btn gb-btn-primary gb-btn-xs" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="gb-btn gb-btn-outline gb-btn-xs">{{ $page }}</a>
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="gb-btn gb-btn-outline gb-btn-xs">Berikutnya</a>
            @else
                <span class="gb-btn gb-btn-xs is-disabled">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
