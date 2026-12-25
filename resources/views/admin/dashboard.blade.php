@extends('layouts.admin')

@section('title', 'Dasbor')

@section('content')
    <dl class="grid gap-4 sm:grid-cols-3">
        @foreach (['Jumlah berita' => $postCount, 'Jumlah pengumuman' => $announcementCount, 'Jumlah komoditas' => $commodityCount] as $label => $count)
            <div class="kartu p-5">
                <dt class="text-tanah">{{ $label }}</dt>
                <dd class="mt-1 font-heading text-3xl font-bold">{{ $count }}</dd>
            </div>
        @endforeach
    </dl>

    <section class="mt-8">
        <h2 class="mb-4 text-xl">Komoditas per status tanam</h2>
        <dl class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach (App\Enums\GrowthStatus::cases() as $status)
                <div class="kartu p-4">
                    <dt><x-growth-status :status="$status" /></dt>
                    <dd class="mt-3 font-heading text-2xl font-bold">{{ $statusCounts[$status->value] ?? 0 }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="mt-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-xl">Komoditas terakhir diperbarui</h2>
            <a href="{{ route('admin.komoditas.index') }}" class="tautan py-1">Kelola semua komoditas</a>
        </div>
        <ul class="kartu divide-y divide-garis">
            @forelse ($latestCommodities as $commodity)
                <li class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 p-4">
                    <span>
                        <span class="mr-2 rounded-sm bg-padi px-2 py-1 text-sm font-semibold">{{ $commodity->garden_block }}</span>
                        <span class="font-semibold">{{ $commodity->name }}</span>
                    </span>
                    <span class="flex flex-wrap items-center gap-3">
                        <x-growth-status :status="$commodity->growth_status" />
                        <time datetime="{{ $commodity->updated_at->toIso8601String() }}" class="text-sm text-tanah">{{ $commodity->updated_at->translatedFormat('j M Y, H.i') }}</time>
                    </span>
                </li>
            @empty
                <li class="p-4">Belum ada komoditas.</li>
            @endforelse
        </ul>
    </section>
@endsection
