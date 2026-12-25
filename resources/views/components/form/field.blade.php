@props(['name', 'label', 'required' => false, 'help' => null])

{{-- Kerangka satu isian: label, isian (slot), keterangan, dan pesan kesalahan. --}}
<div {{ $attributes }}>
    <label for="{{ $name }}" class="mb-1 block font-semibold">
        {{ $label }} @unless ($required)<span class="font-normal text-tanah">(opsional)</span>@endunless
    </label>
    {{ $slot }}
    @if ($help)
        <p id="{{ $name }}-bantuan" class="mt-1 text-sm text-tanah">{{ $help }}</p>
    @endif
    @error($name)
        <p id="{{ $name }}-salah" class="mt-1 text-sm font-semibold text-bahaya">{{ $message }}</p>
    @enderror
</div>
