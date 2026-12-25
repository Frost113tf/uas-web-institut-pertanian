@extends('layouts.admin')

@section('title', 'Komoditas')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <form action="{{ route('admin.komoditas.index') }}" method="get" role="search" class="grow sm:max-w-md">
            <label for="q" class="mb-1 block font-semibold">Cari komoditas</label>
            <div class="flex gap-2">
                <input id="q" name="q" type="search" value="{{ $keyword }}" placeholder="Nama atau blok kebun" class="isian">
                <button type="submit" class="tombol tombol-garis">Cari</button>
            </div>
        </form>
        <a href="{{ route('admin.komoditas.create') }}" class="tombol tombol-utama">Tambah komoditas</a>
    </div>

    <x-admin.table :columns="['Foto', 'Nama', 'Kategori', 'Blok', 'Status tanam', 'Publikasi']" :items="$commodities"
                   :empty="$keyword === '' ? 'Belum ada komoditas' : 'Tidak ada komoditas yang cocok'">
        @foreach ($commodities as $commodity)
            <tr>
                <td><x-photo :src="$commodity->image_url" :alt="'Foto '.$commodity->name" class="aspect-4/3 max-w-20 rounded-sm" /></td>
                <td>
                    <span>
                        <span class="block font-semibold">{{ $commodity->name }}</span>
                        <span class="block text-sm italic text-tanah">{{ $commodity->latin_name }}</span>
                    </span>
                </td>
                <td data-label="Kategori">{{ $commodity->category->label() }}</td>
                <td data-label="Blok"><span class="whitespace-nowrap rounded-sm bg-padi px-2 py-1 text-sm font-semibold">{{ $commodity->garden_block }}</span></td>
                <td data-label="Status tanam"><x-growth-status :status="$commodity->growth_status" /></td>
                <td data-label="Publikasi"><x-admin.publish-status :model="$commodity" /></td>
                <x-admin.actions :model="$commodity" route="admin.komoditas" :name="$commodity->name" label="komoditas" />
            </tr>
        @endforeach
    </x-admin.table>
@endsection
