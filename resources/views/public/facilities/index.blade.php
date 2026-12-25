@extends('layouts.public')

@section('title', 'Fasilitas')

@section('content')
    <div class="wadah py-10">
        <x-page-header title="Fasilitas">Sarana praktik lapangan, pembibitan, analisis tanah, dan pustaka.</x-page-header>

        @if ($facilities->isEmpty())
            <x-empty-state title="Belum ada fasilitas">Data fasilitas belum diisi.</x-empty-state>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($facilities as $facility)
                    <article class="kartu overflow-hidden">
                        <x-photo :src="$facility->image_url" :alt="'Foto '.$facility->name" class="aspect-video" />
                        <div class="p-5">
                            <h2 class="text-xl">{{ $facility->name }}</h2>
                            <p class="mt-2">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
