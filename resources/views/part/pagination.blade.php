@if ($paginator->hasPages())
<nav class="pagination mp-pagination" aria-label="صفحه‌بندی">
    @if ($paginator->onFirstPage())
    <a class="disabled mp-pagination__arrow" href="#" aria-label="صفحه قبل"><i class="fas fa-chevron-right"></i></a>
    @else
        <a rel="prev" class="mp-pagination__arrow" href="{{ $paginator->previousPageUrl() }}" aria-label="صفحه قبل"><i class="fas fa-chevron-right"></i></a>
    @endif
    @foreach ($elements as $element)
        @if (is_string($element))
            <a href="#" class="mp-pagination__dots">{{$element}}</a>
        @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <a class="active" aria-current="page" href="{{preg_replace('/\?page=[1]$/','',$url)}}">{{ $page }}</a>
                    @else
                        <a href="{{preg_replace('/\?page=[1]$/','',$url)}}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
    @endforeach
    @if ($paginator->hasMorePages())
        <a rel="next" class="mp-pagination__arrow" href="{{ $paginator->nextPageUrl() }}" aria-label="صفحه بعد"><i class="fas fa-chevron-left"></i></a>
    @else
        <a class="disabled mp-pagination__arrow" href="#" aria-label="صفحه بعد"><i class="fas fa-chevron-left"></i></a>
    @endif
</nav>
    @endif
