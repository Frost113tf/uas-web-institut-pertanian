@extends('layouts.public')

@section('title', 'Akses ditolak')

@section('content')
    <div class="wadah py-16">
        <h1 class="text-3xl md:text-4xl">Akses ditolak</h1>
        <p class="mt-3 max-w-prose text-lg">Akun Anda tidak punya hak untuk membuka halaman ini.</p>
        <a href="{{ route('admin.dasbor') }}" class="tombol tombol-utama mt-6">Kembali ke dasbor</a>
    </div>
@endsection
