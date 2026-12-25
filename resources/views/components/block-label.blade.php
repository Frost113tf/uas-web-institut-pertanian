@props(['block'])

{{-- Elemen khas situs: papan kode petak kebun. --}}
<span {{ $attributes->class('absolute left-3 top-3 rounded-sm bg-padi px-2.5 py-1 text-sm font-semibold text-teks') }}>
    <span class="sr-only">Blok kebun</span> {{ $block }}
</span>
