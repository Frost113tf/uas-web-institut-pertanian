@extends('layouts.admin')

@section('title', $facility->exists ? 'Ubah fasilitas' : 'Tambah fasilitas')

@section('content')
    <x-admin.form :model="$facility" route="admin.fasilitas">
        <x-form.input name="name" label="Nama" :value="$facility->name" required maxlength="150" />
        <x-form.textarea name="description" label="Deskripsi" :value="$facility->description" required rows="4" />
        <x-form.input name="sort_order" label="Urutan tampil" type="number" :value="$facility->sort_order ?? 0" required help="Angka kecil tampil lebih dulu." />
        <x-form.image :url="$facility->image_url" />
    </x-admin.form>
@endsection
