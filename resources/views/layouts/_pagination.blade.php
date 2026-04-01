@if($paginator->hasPages())
<div class="pagination">
    <span>
        Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }} results
    </span>
    <div class="pagination-links">
        {{-- Previous --}}
        @if($paginator->onFirstPage())
            <span class="disabled"><i data-lucide="chevron-left" style="width:13px;height:13px"></i></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"><i data-lucide="chevron-left" style="width:13px;height:13px"></i></a>
        @endif

        {{-- Page numbers --}}
        @foreach($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if($page == $paginator->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        {{-- Next --}}
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"><i data-lucide="chevron-right" style="width:13px;height:13px"></i></a>
        @else
            <span class="disabled"><i data-lucide="chevron-right" style="width:13px;height:13px"></i></span>
        @endif
    </div>
</div>
@endif
