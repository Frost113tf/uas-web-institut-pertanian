@extends('layouts.admin')

@section('title', 'Fasilitas')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.fasilitas.create') }}" class="tombol tombol-utama max-sm:w-full">Tambah fasilitas</a>
    </div>

    <x-admin.table :columns="['Foto', 'Nama', 'Urutan']" :items="$facilities" empty="Belum ada fasilitas">
        @foreach ($facilities as $facility)
            <tr>
                <td><x-photo :src="$facility->image_url" :alt="'Foto '.$facility->name" class="aspect-4/3 max-w-20 rounded-sm" /></td>
                <td class="font-semibold">{{ $facility->name }}</td>
                <td data-label="Urutan">{{ $facility->sort_order }}</td>
                <x-admin.actions :model="$facility" route="admin.fasilitas" :name="$facility->name" label="fasilitas" />
            </tr>
        @endforeach
    </x-admin.table>
@endsection
