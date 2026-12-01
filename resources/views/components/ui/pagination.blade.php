@props(['paginator'])

@if ($paginator->hasPages() || $paginator->total() > 0)
    <div class="mt-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#26652E]">
        <div class="font-medium">
            Showing {{ $paginator->firstItem() ?? 0 }} - {{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }} data
        </div>

        @if ($paginator->hasPages())
            <div class="flex items-center gap-1.5">
                @if ($paginator->onFirstPage())
                    <span class="px-3.5 py-2 rounded-xl border border-[#DCE5DD] bg-[#EFF3EF] text-[#9CA3AF] cursor-not-allowed">
                        &lt; Prev
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}"
                       class="px-3.5 py-2 rounded-xl border border-[#DCE5DD] bg-[#EFF3EF] text-[#1A1A1A] hover:bg-white transition-colors">
                        &lt; Prev
                    </a>
                @endif

                @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span class="w-9 h-9 rounded-xl bg-[#26652E] text-white font-semibold flex items-center justify-center">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="w-9 h-9 rounded-xl border border-[#DCE5DD] bg-[#EFF3EF] text-[#1A1A1A] hover:bg-white flex items-center justify-center transition-colors">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}"
                       class="px-3.5 py-2 rounded-xl border border-[#DCE5DD] bg-[#EFF3EF] text-[#1A1A1A] hover:bg-white transition-colors">
                        Next &gt;
                    </a>
                @else
                    <span class="px-3.5 py-2 rounded-xl border border-[#DCE5DD] bg-[#EFF3EF] text-[#9CA3AF] cursor-not-allowed">
                        Next &gt;
                    </span>
                @endif
            </div>
        @endif
    </div>
@endif
