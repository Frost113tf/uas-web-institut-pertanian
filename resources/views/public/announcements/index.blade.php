@extends('layouts.public')

@section('title', 'Pengumuman')

@section('content')
    <div class="wadah py-10">
        <x-page-header title="Pengumuman" :count="$announcements->total().' pengumuman'">Jadwal akademik, pendaftaran, dan layanan untuk petani mitra yang masih berlaku.</x-page-header>

        @if ($announcements->isEmpty())
            <x-empty-state title="Belum ada pengumuman">Tidak ada pengumuman yang sedang berlaku.</x-empty-state>
        @else
            <ul class="kartu divide-y divide-garis">
                @foreach ($announcements as $announcement)
                    <li class="grid gap-1 p-5 md:grid-cols-[12rem_1fr] md:gap-6">
                        <time datetime="{{ $announcement->published_at->toDateString() }}" class="font-semibold text-tanah">{{ $announcement->published_at->translatedFormat('j F Y') }}</time>
                        <div>
                            <h2 class="text-lg"><a href="{{ route('pengumuman.show', $announcement->slug) }}" class="underline-offset-4 hover:text-daun hover:underline">{{ $announcement->title }}</a></h2>
                            @if ($announcement->expires_at)
                                <p class="mt-1">Berlaku sampai {{ $announcement->expires_at->translatedFormat('j F Y') }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
            {{ $announcements->links('components.pagination') }}
        @endif
    </div>
@endsection
