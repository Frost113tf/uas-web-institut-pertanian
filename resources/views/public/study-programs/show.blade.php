@extends('layouts.public')

@section('title', $studyProgram->name)

@section('content')
    <div class="wadah py-10">
        <x-breadcrumb parent="Program Studi" route="program-studi.index" :current="$studyProgram->name" />

        <section class="kartu grid items-start gap-6 p-5 md:grid-cols-[2fr_1fr] md:gap-10 md:p-8">
            <div>
                <h1 class="text-3xl md:text-4xl">{{ $studyProgram->name }}</h1>
                <x-paragraphs :text="$studyProgram->description" class="mt-4 text-lg" />
            </div>
            <dl class="space-y-3 rounded-sm border border-garis bg-latar p-5">
                <div><dt class="text-tanah">Ketua program studi</dt><dd class="font-semibold">{{ $studyProgram->head_name }}</dd></div>
                <div><dt class="text-tanah">Jenjang</dt><dd class="font-semibold">{{ $studyProgram->level }}</dd></div>
                <div><dt class="text-tanah">Akreditasi</dt><dd class="font-semibold">{{ $studyProgram->accreditation }}</dd></div>
            </dl>
        </section>

        <section class="mt-12">
            <x-section-heading title="Komoditas yang dikelola" :href="route('komoditas.index')" link="Lihat semua komoditas" />
            @if ($commodities->isEmpty())
                <p>Program studi ini belum mengelola komoditas.</p>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($commodities as $commodity)
                        <x-commodity-card :commodity="$commodity" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
