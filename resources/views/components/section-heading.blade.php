@props(['title', 'href' => null, 'link' => null])

<div class="mb-6 flex flex-wrap items-end justify-between gap-x-6 gap-y-2 border-b border-garis pb-3">
    <h2 class="text-2xl md:text-3xl">{{ $title }}</h2>
    @if ($href)
        <a href="{{ $href }}" class="tautan inline-flex items-center gap-2 py-1">{{ $link }} <x-icon name="kanan" class="size-4" /></a>
    @endif
</div>
