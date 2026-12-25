@extends('layouts.admin')

@section('title', 'Berita')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.berita.create') }}" class="tombol tombol-utama max-sm:w-full">Tambah berita</a>
    </div>

    <x-admin.table :columns="['Foto', 'Judul', 'Penulis', 'Tanggal terbit', 'Status']" :items="$posts" empty="Belum ada berita">
        @foreach ($posts as $post)
            <tr>
                <td><x-photo :src="$post->image_url" :alt="'Foto '.$post->title" class="aspect-4/3 max-w-20 rounded-sm" /></td>
                <td class="font-semibold">{{ $post->title }}</td>
                <td data-label="Penulis">{{ $post->user?->name ?? '-' }}</td>
                <td data-label="Tanggal terbit">{{ $post->published_at?->translatedFormat('j M Y') ?? '-' }}</td>
                <td data-label="Status"><x-admin.publish-status :model="$post" /></td>
                <x-admin.actions :model="$post" route="admin.berita" :name="$post->title" label="berita" />
            </tr>
        @endforeach
    </x-admin.table>
@endsection
