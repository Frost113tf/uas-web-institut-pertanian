@extends('layouts.admin')

@section('title', $post->exists ? 'Ubah berita' : 'Tambah berita')

@section('content')
    <x-admin.form :model="$post" route="admin.berita">
        <x-form.input name="title" label="Judul" :value="$post->title" required maxlength="200" />
        <x-form.textarea name="excerpt" label="Ringkasan" :value="$post->excerpt" required maxlength="300" rows="3" help="Tampil di kartu berita, maksimal 300 karakter." />
        <x-form.textarea name="body" label="Isi" :value="$post->body" required rows="12" help="Pisahkan paragraf dengan satu baris kosong." />
        <x-form.image :url="$post->image_url" />
        <x-form.input name="published_at" label="Tanggal terbit" type="datetime-local" :value="$post->published_at?->format('Y-m-d\TH:i')" help="Kosongkan untuk terbit sekarang. Tanggal di masa depan berarti dijadwalkan." />
        <x-form.publish :checked="$post->is_published" />
    </x-admin.form>
@endsection
