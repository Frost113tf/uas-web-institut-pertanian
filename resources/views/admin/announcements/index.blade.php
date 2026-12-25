@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.pengumuman.create') }}" class="tombol tombol-utama max-sm:w-full">Tambah pengumuman</a>
    </div>

    <x-admin.table :columns="['Judul', 'Tanggal terbit', 'Berlaku sampai', 'Status']" :items="$announcements" empty="Belum ada pengumuman">
        @foreach ($announcements as $announcement)
            <tr>
                <td class="font-semibold">{{ $announcement->title }}</td>
                <td data-label="Tanggal terbit">{{ $announcement->published_at?->translatedFormat('j M Y') ?? '-' }}</td>
                <td data-label="Berlaku sampai">{{ $announcement->expires_at?->translatedFormat('j M Y') ?? 'Tanpa batas' }}</td>
                <td data-label="Status"><x-admin.publish-status :model="$announcement" /></td>
                <x-admin.actions :model="$announcement" route="admin.pengumuman" :name="$announcement->title" label="pengumuman" />
            </tr>
        @endforeach
    </x-admin.table>
@endsection
