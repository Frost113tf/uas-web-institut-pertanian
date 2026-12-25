@extends('layouts.public')

@section('title', 'Berita')

@section('content')
    <div class="wadah py-10">
        <x-page-header title="Berita kampus" :count="$posts->total().' berita'">Kegiatan kebun percobaan, penelitian, dan pendampingan petani.</x-page-header>

        @if ($posts->isEmpty())
            <x-empty-state title="Belum ada berita">Berita yang diterbitkan akan muncul di halaman ini.</x-empty-state>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
            {{ $posts->links('components.pagination') }}
        @endif
    </div>
@endsection
