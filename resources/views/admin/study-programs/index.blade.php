@extends('layouts.admin')

@section('title', 'Program studi')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.program-studi.create') }}" class="tombol tombol-utama max-sm:w-full">Tambah program studi</a>
    </div>

    <x-admin.table :columns="['Nama', 'Jenjang', 'Akreditasi', 'Ketua', 'Komoditas']" :items="$studyPrograms" empty="Belum ada program studi">
        @foreach ($studyPrograms as $studyProgram)
            <tr>
                <td class="font-semibold">{{ $studyProgram->name }}</td>
                <td data-label="Jenjang">{{ $studyProgram->level }}</td>
                <td data-label="Akreditasi">{{ $studyProgram->accreditation }}</td>
                <td data-label="Ketua">{{ $studyProgram->head_name }}</td>
                <td data-label="Komoditas">{{ $studyProgram->commodities_count }}</td>
                <x-admin.actions :model="$studyProgram" route="admin.program-studi" :name="$studyProgram->name" label="program studi" />
            </tr>
        @endforeach
    </x-admin.table>
@endsection
