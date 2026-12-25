@props(['columns', 'items', 'empty'])

{{-- Daftar admin: kepala tabel, baris (slot), pesan kosong, dan paginasi. --}}
@if ($items->isEmpty())
    <x-empty-state :title="$empty" />
@else
    <div class="kartu overflow-hidden">
        <table class="tabel">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        <th scope="col">{{ $column }}</th>
                    @endforeach
                    <th scope="col" class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>{{ $slot }}</tbody>
        </table>
    </div>
    {{ $items->links('components.pagination') }}
@endif
