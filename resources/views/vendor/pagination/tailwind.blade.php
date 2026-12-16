@if ($paginator->hasPages())
<nav class="pager" aria-label="Pagination">
    @if ($paginator->onFirstPage())
        <span class="pager__step is-off"><x-icon name="arrow-left"/> Previous</span>
    @else
        <a class="pager__step" href="{{ $paginator->previousPageUrl() }}" rel="prev"><x-icon name="arrow-left"/> Previous</a>
    @endif
    <div class="pager__pages">
        @foreach ($elements as $element)
            @if (is_string($element))<span class="pager__gap">{{ $element }}</span>@endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())<span class="pager__page is-current" aria-current="page">{{ $page }}</span>
                    @else<a class="pager__page" href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>@endif
                @endforeach
            @endif
        @endforeach
    </div>
    @if ($paginator->hasMorePages())
        <a class="pager__step" href="{{ $paginator->nextPageUrl() }}" rel="next">Next <x-icon name="arrow-right"/></a>
    @else
        <span class="pager__step is-off">Next <x-icon name="arrow-right"/></span>
    @endif
</nav>
@endif
