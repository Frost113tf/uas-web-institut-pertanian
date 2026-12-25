@extends('layouts.admin')

@section('title', $announcement->exists ? 'Ubah pengumuman' : 'Tambah pengumuman')

@section('content')
    <x-admin.form :model="$announcement" route="admin.pengumuman">
        <x-form.input name="title" label="Judul" :value="$announcement->title" required maxlength="200" />
        <x-form.textarea name="body" label="Isi" :value="$announcement->body" required rows="10" help="Pisahkan paragraf dengan satu baris kosong." />
        <div class="grid items-start gap-6 md:grid-cols-2">
            <x-form.input name="published_at" label="Tanggal terbit" type="datetime-local" :value="$announcement->published_at?->format('Y-m-d\TH:i')" help="Kosongkan untuk terbit sekarang." />
            <x-form.input name="expires_at" label="Berlaku sampai" type="datetime-local" :value="$announcement->expires_at?->format('Y-m-d\TH:i')" help="Kosongkan jika tidak ada batas waktu." />
        </div>
        <x-form.publish :checked="$announcement->is_published" />
    </x-admin.form>
@endsection
