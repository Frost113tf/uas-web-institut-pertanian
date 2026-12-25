@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.pengguna.create') }}" class="tombol tombol-utama max-sm:w-full">Tambah pengguna</a>
    </div>

    <x-admin.table :columns="['Nama', 'Email', 'Role']" :items="$users" empty="Belum ada pengguna">
        @foreach ($users as $user)
            <tr>
                <td class="font-semibold">{{ $user->name }}</td>
                <td data-label="Email" class="break-all">{{ $user->email }}</td>
                <td data-label="Role">{{ $user->role->label() }}</td>
                <x-admin.actions :model="$user" route="admin.pengguna" :name="$user->name" label="pengguna" :deletable="! $user->is(auth()->user())" />
            </tr>
        @endforeach
    </x-admin.table>
@endsection
