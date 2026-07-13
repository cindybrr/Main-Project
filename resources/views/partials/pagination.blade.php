@if ($paginator->hasPages())
    <div class="pagination-container">
        {{-- Info showing --}}
        <div class="pagination-info">
            Menampilkan <span>{{ $paginator->firstItem() }}</span> sampai <span>{{ $paginator->lastItem() }}</span> dari <span>{{ $paginator->total() }}</span> data
        </div>

        {{-- Control buttons --}}
        <ul class="pagination-buttons">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="pagination-btn disabled">
                    <span><i class="fas fa-chevron-left" style="margin-right: 4px;"></i> Prev</span>
                </li>
            @else
                <li class="pagination-btn">
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="fas fa-chevron-left" style="margin-right: 4px;"></i> Prev</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="pagination-btn disabled ellipsis"><span>{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="pagination-btn active"><span>{{ $page }}</span></li>
                        @else
                            <li class="pagination-btn"><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="pagination-btn">
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">Next <i class="fas fa-chevron-right" style="margin-left: 4px;"></i></a>
                </li>
            @else
                <li class="pagination-btn disabled">
                    <span>Next <i class="fas fa-chevron-right" style="margin-left: 4px;"></i></span>
                </li>
            @endif
        </ul>
    </div>

    <style>
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            width: 100%;
            margin-top: 8px;
        }
        .pagination-info {
            font-size: 13px;
            color: var(--text-secondary);
        }
        .pagination-info span {
            font-weight: 700;
            color: var(--text-primary);
        }
        .pagination-buttons {
            display: inline-flex;
            align-items: center;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 5px;
            background: var(--bg-page);
            padding: 4px;
            border-radius: var(--r-md);
            border: 1px solid var(--border);
        }
        .pagination-btn {
            margin: 0;
            padding: 0;
        }
        .pagination-btn a, .pagination-btn span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: var(--r-sm);
            cursor: pointer;
            transition: all var(--t);
        }
        .pagination-btn a:hover {
            background: var(--bg-card);
            color: var(--primary-color);
            box-shadow: var(--shadow-xs);
        }
        .pagination-btn.active span {
            background: var(--gradient-main);
            color: white !important;
            box-shadow: 0 4px 10px rgba(236, 72, 153, 0.35);
        }
        .pagination-btn.disabled span {
            color: var(--text-muted);
            cursor: not-allowed;
        }
        .pagination-btn.ellipsis span {
            min-width: 24px;
            padding: 0;
        }
        
        @media (max-width: 600px) {
            .pagination-container {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }
    </style>
@endif
