@props(['title', 'count' => null])

<div class="mb-8 flex flex-wrap items-end justify-between gap-x-6 gap-y-3 border-b border-garis pb-6">
    <div class="max-w-2xl">
        <h1 class="text-3xl md:text-4xl">{{ $title }}</h1>
        <p class="mt-2 text-lg">{{ $slot }}</p>
    </div>
    @if ($count)
        <p class="font-semibold text-tanah">{{ $count }}</p>
    @endif
</div>
