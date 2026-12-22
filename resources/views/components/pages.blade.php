@props(['items'])
@if($items->hasPages())
<div class="pages spread">
    @if($items->onFirstPage())<span></span>@else<a class="btn outline" rel="prev" href="{{ $items->previousPageUrl() }}"><x-icon name="back"/> Previous</a>@endif
    <span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
    @if($items->hasMorePages())<a class="btn outline" rel="next" href="{{ $items->nextPageUrl() }}">Next <x-icon name="arrow"/></a>@else<span></span>@endif
</div>
@endif
