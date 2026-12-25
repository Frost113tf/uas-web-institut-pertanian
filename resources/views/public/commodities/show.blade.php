@extends('layouts.public')

@section('title', $commodity->name)

@php
    // Data yang kosong tidak ditampilkan.
    $details = array_filter([
        'Varietas' => $commodity->variety,
        'Kategori' => $commodity->category->label(),
        'Blok kebun' => $commodity->garden_block,
        'Luas tanam' => $commodity->area_m2 === null ? null : Number::format($commodity->area_m2, maxPrecision: 2, locale: 'id').' m²',
        'Musim tanam' => $commodity->planting_season,
        'Tanggal tanam' => $commodity->planted_at?->translatedFormat('j F Y'),
        'Perkiraan panen' => $commodity->harvest_estimate_at?->translatedFormat('j F Y'),
    ]);
@endphp

@section('content')
    <div class="wadah py-10">
        <x-breadcrumb parent="Komoditas" route="komoditas.index" :current="$commodity->name" />

        <div class="grid items-start gap-8 lg:grid-cols-2">
            <div class="relative">
                <x-photo :src="$commodity->image_url" :alt="'Tanaman '.$commodity->name" class="aspect-4/3 rounded-md" />
                <x-block-label :block="$commodity->garden_block" />
            </div>
            <div>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <h1 class="text-3xl md:text-4xl">{{ $commodity->name }}</h1>
                    <x-growth-status :status="$commodity->growth_status" class="mt-2" />
                </div>
                @if ($commodity->latin_name)
                    <p class="mt-1 text-lg italic text-tanah">{{ $commodity->latin_name }}</p>
                @endif

                <dl class="kartu mt-5 divide-y divide-garis">
                    @foreach ($details as $label => $value)
                        <div class="grid grid-cols-[2fr_3fr] gap-4 px-4 py-2.5">
                            <dt class="text-tanah">{{ $label }}</dt>
                            <dd class="font-semibold">{{ $value }}</dd>
                        </div>
                    @endforeach
                    @if ($commodity->studyProgram)
                        <div class="grid grid-cols-[2fr_3fr] gap-4 px-4 py-2.5">
                            <dt class="text-tanah">Prodi pengelola</dt>
                            <dd><a class="tautan underline" href="{{ route('program-studi.show', $commodity->studyProgram->slug) }}">{{ $commodity->studyProgram->name }}</a></dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>

        <section class="mt-10 grid gap-4 lg:grid-cols-[1fr_2fr]">
            <h2 class="text-2xl">Deskripsi</h2>
            <x-paragraphs :text="$commodity->description" class="text-lg" />
        </section>

        @if ($related->isNotEmpty())
            <section class="mt-12">
                <x-section-heading title="Komoditas lain di kategori ini" :href="route('komoditas.index', ['kategori' => $commodity->category->value])" link="Lihat semua" />
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-commodity-card :commodity="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
