@props(['commodity'])

<article class="kartu relative flex flex-col overflow-hidden hover:border-daun">
    <div class="relative">
        <x-photo :src="$commodity->image_url" :alt="'Tanaman '.$commodity->name" class="aspect-4/3" />
        <x-block-label :block="$commodity->garden_block" />
    </div>
    <div class="flex grow flex-col p-4">
        <h3 class="text-lg">
            {{-- Lapisan after membuat seluruh kartu dapat diklik lewat satu tautan. --}}
            <a href="{{ route('komoditas.show', $commodity->slug) }}" class="after:absolute after:inset-0">{{ $commodity->name }}</a>
        </h3>
        @if ($commodity->latin_name)
            <p class="italic text-tanah">{{ $commodity->latin_name }}</p>
        @endif
        <div class="mt-auto pt-3">
            <div class="flex flex-wrap items-center justify-between gap-1 border-t border-garis pt-3">
                <span class="text-sm font-semibold text-tanah">{{ $commodity->category->label() }}</span>
                <x-growth-status :status="$commodity->growth_status" />
            </div>
        </div>
    </div>
</article>
