@extends('layouts.admin')

@section('title', $user->exists ? 'Ubah pengguna' : 'Tambah pengguna')

@section('content')
    <x-admin.form :model="$user" route="admin.pengguna">
        <x-form.input name="name" label="Nama" :value="$user->name" required maxlength="255" />
        <x-form.input name="email" label="Email" type="email" :value="$user->email" required maxlength="255" autocomplete="off" />
        @if ($user->is(auth()->user()))
            <input type="hidden" name="role" value="{{ $user->role->value }}">
            <p>Role: <strong>{{ $user->role->label() }}</strong>. Role akun sendiri tidak dapat diubah.</p>
        @else
            <x-form.select name="role" label="Role" :options="App\Enums\UserRole::options()" :value="$user->role?->value" placeholder="Pilih role" required />
        @endif
        <div class="grid items-start gap-6 md:grid-cols-2">
            <x-form.input name="password" label="Password" type="password" :required="! $user->exists" autocomplete="new-password"
                          :help="$user->exists ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.'" />
            <x-form.input name="password_confirmation" label="Ulangi password" type="password" :required="! $user->exists" autocomplete="new-password" />
        </div>
    </x-admin.form>
@endsection
