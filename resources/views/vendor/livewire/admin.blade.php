@php
    if (! isset($scrollTo)) {
        $scrollTo = 'body';
    }

    $scrollIntoViewJsSnippet = ($scrollTo !== false)
        ? <<<JS
           (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
        JS
        : '';
@endphp

<div>
    @if ($paginator->hasPages())
        <ul class="pagination justify-content-center justify-content-md-start">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <a href="#" class="page-link" aria-hidden="true">
                        Prev
                    </a>
                </li>
            @else
                <li class="page-item">
                    <a href="#"
                       dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}"
                       class="page-link" wire:click="previousPage('{{ $paginator->getPageName() }}')"
                       x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled"
                       aria-label="@lang('pagination.previous')">
                        Prev
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true"><span
                            class="page-link">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active"
                                wire:key="paginator-{{ $paginator->getPageName() }}-page-{{ $page }}"
                                aria-current="page"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"
                                wire:key="paginator-{{ $paginator->getPageName() }}-page-{{ $page }}">
                                <a href="#" class="page-link"
                                   wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                   x-on:click="{{ $scrollIntoViewJsSnippet }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a href="#"
                       dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}"
                       class="page-link" wire:click="nextPage('{{ $paginator->getPageName() }}')"
                       x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled"
                       aria-label="@lang('pagination.next')">
                        Next
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <a class="page-link" aria-hidden="true">
                        Next
                    </a>
                </li>
            @endif
        </ul>
    @endif
</div>
