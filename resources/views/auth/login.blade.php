<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | {{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center p-4">
    <main class="kartu w-full max-w-md p-6 md:p-8">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3 border-b border-garis pb-5">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-sm bg-daun text-white">
                <x-icon name="tunas" class="size-6" />
            </span>
            <span class="font-heading text-lg font-bold leading-tight text-daun">{{ config('app.name') }}</span>
        </a>

        <h1 class="mt-5 text-2xl">Masuk pengelola situs</h1>

        <form action="{{ route('login') }}" method="post" class="mt-5 space-y-5">
            @csrf
            <x-form.input name="email" label="Email" type="email" required autocomplete="username" autofocus />
            <x-form.input name="password" label="Password" type="password" required autocomplete="current-password" />
            <button type="submit" class="tombol tombol-utama w-full">Masuk</button>
        </form>
    </main>
</body>
</html>
