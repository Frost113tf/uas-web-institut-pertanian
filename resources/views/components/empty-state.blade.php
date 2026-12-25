@props(['title'])

<div class="kartu px-6 py-12 text-center">
    <x-icon name="tunas" class="mx-auto size-10 text-tanah" />
    <h2 class="mt-3 text-xl">{{ $title }}</h2>
    <div class="mx-auto mt-2 max-w-md">{{ $slot }}</div>
</div>
