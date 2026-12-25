@props(['src' => null, 'alt'])

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->class('w-full object-cover') }}>
@else
    <div role="img" aria-label="{{ $alt }} (foto belum tersedia)" {{ $attributes->class('flex w-full items-center justify-center bg-garis/60 text-tanah') }}>
        <x-icon name="foto" class="size-10" />
    </div>
@endif
