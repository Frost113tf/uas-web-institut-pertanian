@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <div class="wadah py-10">
        <x-page-header title="Program studi">Setiap program studi mengelola petak praktiknya sendiri di kebun percobaan.</x-page-header>

        @if ($studyPrograms->isEmpty())
            <x-empty-state title="Belum ada program studi">Data program studi belum diisi.</x-empty-state>
        @else
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($studyPrograms as $studyProgram)
                    <article class="kartu relative flex flex-col p-6 hover:border-daun">
                        <p class="font-semibold text-tanah">{{ $studyProgram->level }}, akreditasi {{ $studyProgram->accreditation }}</p>
                        <h2 class="mt-1 text-xl md:text-2xl">
                            <a href="{{ route('program-studi.show', $studyProgram->slug) }}" class="after:absolute after:inset-0">{{ $studyProgram->name }}</a>
                        </h2>
                        <p class="mt-3">{{ Str::before($studyProgram->description, "\n") }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
