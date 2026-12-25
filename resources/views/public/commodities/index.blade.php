@extends('layouts.public')

@section('title', 'Katalog Komoditas')

@section('content')
    <div class="wadah py-10">
        <x-page-header title="Katalog komoditas kebun percobaan" :count="$commodities->total().' komoditas'">
            Tanaman yang sedang dibudidayakan dan diamati di petak kebun percobaan.
        </x-page-header>

        <form action="{{ route('komoditas.index') }}" method="get" role="search"
              class="kartu mb-8 grid gap-4 p-4 md:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_auto] lg:items-end">
            <div>
                <label for="q" class="mb-1 block font-semibold">Pencarian</label>
                <input id="q" name="q" type="search" value="{{ $keyword }}" placeholder="Cari nama, nama latin, atau varietas" class="isian">
            </div>
            <div>
                <label for="kategori" class="mb-1 block font-semibold">Kategori</label>
                <select id="kategori" name="kategori" class="isian">
                    <option value="">Semua kategori</option>
                    @foreach (App\Enums\CommodityCategory::cases() as $option)
                        <option value="{{ $option->value }}" @selected($option === $category)>{{ $option->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="mb-1 block font-semibold">Status tanam</label>
                <select id="status" name="status" class="isian">
                    <option value="">Semua status</option>
                    @foreach (App\Enums\GrowthStatus::cases() as $option)
                        <option value="{{ $option->value }}" @selected($option === $status)>{{ $option->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-4 self-end">
                <button type="submit" class="tombol tombol-utama grow">Terapkan</button>
                @if ($keyword !== '' || $category || $status)
                    <a href="{{ route('komoditas.index') }}" class="tautan py-2">Hapus filter</a>
                @endif
            </div>
        </form>

        @if ($commodities->isEmpty())
            <x-empty-state title="Tidak ada komoditas yang cocok">
                <p>Coba kata kunci lain atau hapus filter untuk melihat semua komoditas.</p>
                <a href="{{ route('komoditas.index') }}" class="tombol tombol-utama mt-5">Hapus filter</a>
            </x-empty-state>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($commodities as $commodity)
                    <x-commodity-card :commodity="$commodity" />
                @endforeach
            </div>
            {{ $commodities->links('components.pagination') }}
        @endif
    </div>
@endsection
