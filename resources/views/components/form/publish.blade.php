@props(['checked' => false])

<div>
    {{-- Kotak yang tidak dicentang tidak dikirim browser, jadi nilai 0 dikirim lewat isian tersembunyi. --}}
    <input type="hidden" name="is_published" value="0">
    <label class="flex min-h-11 items-center gap-3 font-semibold">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $checked)) class="size-5 accent-daun">
        Terbitkan di halaman publik
    </label>
    @error('is_published')
        <p class="mt-1 text-sm font-semibold text-bahaya">{{ $message }}</p>
    @enderror
</div>
