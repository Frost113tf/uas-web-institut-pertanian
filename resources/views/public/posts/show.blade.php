@extends('layouts.public')

@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')
    <article class="wadah py-10">
        <x-breadcrumb parent="Berita" route="berita.index" :current="$post->title" />

        <div class="mx-auto max-w-3xl">
            <h1 class="text-3xl md:text-4xl">{{ $post->title }}</h1>
            <p class="mt-3 text-tanah">
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time>, oleh {{ $post->user?->name ?? 'Humas '.config('app.name') }}
            </p>
            <x-photo :src="$post->image_url" alt="" class="mt-6 aspect-video rounded-md" />
            <x-paragraphs :text="$post->body" class="mt-6 text-lg" />
            <a href="{{ route('berita.index') }}" class="tautan mt-8 inline-flex items-center gap-2 py-2"><x-icon name="kiri" class="size-4" /> Kembali ke daftar berita</a>
        </div>
    </article>
@endsection
