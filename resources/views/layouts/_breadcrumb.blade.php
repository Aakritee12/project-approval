@if(!empty($crumbs))
<nav class="breadcrumb" aria-label="Breadcrumb">
    @foreach($crumbs as $label => $url)
        @if(!$loop->last)
            <a href="{{ $url }}">{{ $label }}</a>
            <span class="breadcrumb-sep">
                <i data-lucide="chevron-right" style="width:12px;height:12px"></i>
            </span>
        @else
            <span>{{ $label }}</span>
        @endif
    @endforeach
</nav>
@endif
