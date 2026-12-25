@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
    <form action="{{ route('admin.pengaturan.update') }}" method="post" class="kartu max-w-4xl space-y-10 p-4 md:p-8">
        @csrf
        @method('PUT')

        <fieldset class="space-y-6">
            <legend class="font-heading text-xl font-bold">Beranda</legend>
            <x-form.input name="hero_title" label="Judul utama" :value="$settings['hero_title']" required maxlength="150" />
            <x-form.textarea name="hero_text" label="Teks pembuka" :value="$settings['hero_text']" required rows="3" maxlength="300" />
        </fieldset>

        <fieldset class="space-y-6">
            <legend class="font-heading text-xl font-bold">Sambutan rektor</legend>
            <x-form.input name="rector_name" label="Nama rektor" :value="$settings['rector_name']" required maxlength="150" />
            <x-form.input name="welcome_title" label="Judul sambutan" :value="$settings['welcome_title']" required maxlength="150" />
            <x-form.textarea name="welcome_quote" label="Kutipan di beranda" :value="$settings['welcome_quote']" required rows="3" maxlength="500" />
            <x-form.textarea name="welcome_body" label="Isi sambutan" :value="$settings['welcome_body']" required rows="10" help="Pisahkan paragraf dengan satu baris kosong." />
        </fieldset>

        <fieldset class="space-y-6">
            <legend class="font-heading text-xl font-bold">Visi dan misi</legend>
            <x-form.textarea name="vision" label="Visi" :value="$settings['vision']" required rows="3" />
            <x-form.textarea name="mission" label="Misi" :value="$settings['mission']" required rows="6" help="Tulis satu misi per baris." />
        </fieldset>

        <fieldset class="space-y-6">
            <legend class="font-heading text-xl font-bold">Alamat dan kontak</legend>
            <x-form.input name="address" label="Alamat" :value="$settings['address']" required maxlength="255" />
            <div class="grid items-start gap-6 md:grid-cols-2">
                <x-form.input name="email" label="Email" type="email" :value="$settings['email']" required maxlength="255" />
                <x-form.input name="phone" label="Telepon" :value="$settings['phone']" required maxlength="50" />
            </div>
        </fieldset>

        <div class="flex justify-end border-t border-garis pt-6">
            <button type="submit" class="tombol tombol-utama">Simpan</button>
        </div>
    </form>
@endsection
