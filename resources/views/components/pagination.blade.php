@if ($paginator->hasPages())
    <nav aria-label="Halaman" class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-garis pt-6">
        <p class="text-tanah">Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }}</p>
        <div class="flex flex-wrap items-center gap-2">
            @if ($paginator->previousPageUrl())
                <a class="tombol tombol-garis" rel="prev" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>
            @endif
            <span class="px-2 font-semibold">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
            @if ($paginator->hasMorePages())
                <a class="tombol tombol-garis" rel="next" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>
            @endif
        </div>
    </nav>
@endif
