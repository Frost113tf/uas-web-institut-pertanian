@props(['model', 'route'])

{{-- Formulir tambah dan ubah. Data yang sudah tersimpan dikirim dengan PUT, data baru dengan POST. --}}
<form action="{{ $model->exists ? route("{$route}.update", $model) : route("{$route}.store") }}" method="post"
      enctype="multipart/form-data" class="kartu max-w-4xl space-y-6 p-4 md:p-8">
    @csrf
    @if ($model->exists)
        @method('PUT')
    @endif

    @if ($errors->any())
        <p role="alert" class="flex items-center gap-2 rounded border border-bahaya px-4 py-3 font-semibold text-bahaya">
            <x-icon name="peringatan" class="size-5 shrink-0" /> Data belum disimpan. Periksa isian yang ditandai.
        </p>
    @endif

    {{ $slot }}

    <div class="flex justify-end gap-3 border-t border-garis pt-6">
        <a href="{{ route("{$route}.index") }}" class="tombol tombol-garis">Batal</a>
        <button type="submit" class="tombol tombol-utama">Simpan</button>
    </div>
</form>
