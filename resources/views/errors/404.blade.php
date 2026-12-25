@extends('layouts.public')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <div class="wadah py-16">
        <h1 class="text-3xl md:text-4xl">Halaman tidak ditemukan</h1>
        <p class="mt-3 max-w-prose text-lg">Alamat yang dibuka salah, atau isinya belum diterbitkan.</p>
        <a href="{{ route('beranda') }}" class="tombol tombol-utama mt-6">Kembali ke beranda</a>
    </div>
@endsection
