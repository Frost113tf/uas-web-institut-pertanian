@extends('layouts.public')

@section('title', $announcement->title)

@section('content')
    <div class="wadah py-10">
        <x-breadcrumb parent="Pengumuman" route="pengumuman.index" :current="$announcement->title" />

        <article class="kartu mx-auto max-w-3xl p-5 md:p-10">
            @if ($announcement->is_expired)
                <p class="mb-4 inline-block rounded-sm bg-[#fbe7de] px-3 py-1 font-semibold text-[#6f2f1a]">Sudah berakhir</p>
            @endif
            <h1 class="text-2xl md:text-3xl">{{ $announcement->title }}</h1>
            <p class="mt-3 border-b border-garis pb-5 text-tanah">
                Diterbitkan {{ $announcement->published_at->translatedFormat('j F Y') }}@if ($announcement->expires_at), berlaku sampai {{ $announcement->expires_at->translatedFormat('j F Y') }}@endif
            </p>
            <x-paragraphs :text="$announcement->body" class="mt-5 text-lg" />
            <a href="{{ route('pengumuman.index') }}" class="tautan mt-8 inline-flex items-center gap-2 py-2"><x-icon name="kiri" class="size-4" /> Kembali ke daftar pengumuman</a>
        </article>
    </div>
@endsection
