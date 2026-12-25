@extends('layouts.admin')

@section('title', $studyProgram->exists ? 'Ubah program studi' : 'Tambah program studi')

@section('content')
    <x-admin.form :model="$studyProgram" route="admin.program-studi">
        <div class="grid items-start gap-6 md:grid-cols-2">
            <x-form.input name="name" label="Nama" :value="$studyProgram->name" required maxlength="150" />
            <x-form.input name="head_name" label="Ketua program studi" :value="$studyProgram->head_name" required maxlength="150" />
            <x-form.input name="level" label="Jenjang" :value="$studyProgram->level" required maxlength="50" placeholder="Contoh: Sarjana (S1)" />
            <x-form.input name="accreditation" label="Akreditasi" :value="$studyProgram->accreditation" required maxlength="50" placeholder="Contoh: Baik Sekali" />
        </div>
        <x-form.textarea name="description" label="Deskripsi" :value="$studyProgram->description" required rows="8" help="Pisahkan paragraf dengan satu baris kosong. Paragraf pertama tampil di daftar program studi." />
    </x-admin.form>
@endsection
