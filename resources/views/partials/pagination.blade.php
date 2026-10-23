@if ($paginator->hasPages())
<nav class="pagination-wrap">
    <div class="pagination">

        {{-- قبلی (در RTL ← سمت راست) --}}
        @if ($paginator->onFirstPage())
            <span class="disabled"><span><i class="fa-solid fa-chevron-right fa-xs"></i></span></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">
                <i class="fa-solid fa-chevron-right fa-xs"></i>
            </a>
        @endif

        {{-- شماره صفحه‌ها --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="disabled"><span>{{ $element }}</span></span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="active"><span>{{ $page }}</span></span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- بعدی --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">
                <i class="fa-solid fa-chevron-left fa-xs"></i>
            </a>
        @else
            <span class="disabled"><span><i class="fa-solid fa-chevron-left fa-xs"></i></span></span>
        @endif

    </div>
</nav>
@endif
