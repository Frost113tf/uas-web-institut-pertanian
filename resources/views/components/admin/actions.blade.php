@props(['model', 'route', 'name', 'label', 'deletable' => true])

{{-- Sel aksi di daftar admin: ubah, dan hapus dengan konfirmasi. --}}
<td data-label="Aksi" x-data>
    <div class="flex items-center justify-end gap-4">
        <a href="{{ route("{$route}.edit", $model) }}" class="tautan py-2">Ubah<span class="sr-only"> {{ $name }}</span></a>

        @if ($deletable)
            <button type="button" class="tautan-bahaya py-2" @click="$refs.dialog.showModal()">Hapus<span class="sr-only"> {{ $name }}</span></button>

            {{-- Elemen dialog menangani fokus dan tombol Escape tanpa kode tambahan. --}}
            <dialog x-ref="dialog" class="kartu m-auto w-[calc(100%-2rem)] max-w-md p-6 text-left backdrop:bg-teks/50" aria-labelledby="hapus-{{ $model->id }}">
                <h2 id="hapus-{{ $model->id }}" class="text-xl">Hapus {{ $label }}?</h2>
                <p class="mt-2"><strong>{{ $name }}</strong> akan dihapus dan tidak dapat dikembalikan.</p>
                <form action="{{ route("{$route}.destroy", $model) }}" method="post" class="mt-6 flex justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="tombol tombol-garis" @click="$refs.dialog.close()">Batal</button>
                    <button type="submit" class="tombol tombol-bahaya">Hapus</button>
                </form>
            </dialog>
        @endif
    </div>
</td>
