@php
    $menu = [
        'beranda' => 'Beranda',
        'profil' => 'Profil',
        'program-studi.index' => 'Program Studi',
        'komoditas.index' => 'Komoditas',
        'berita.index' => 'Berita',
        'pengumuman.index' => 'Pengumuman',
        'fasilitas.index' => 'Fasilitas',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | @endif{{ config('app.name') }}</title>
    <meta name="description" content="@yield('description', $settings['hero_text'])">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-20 focus:rounded focus:bg-white focus:px-4 focus:py-2">
        Lewati ke isi
    </a>

    <header class="sticky top-0 z-10 border-b border-garis bg-white" x-data="{ open: false }" @keydown.escape.window="open = false">
        <div class="wadah flex items-center justify-between gap-4 py-3">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-sm bg-daun text-white">
                    <x-icon name="tunas" class="size-6" />
                </span>
                <span>
                    <span class="block font-heading text-lg font-bold leading-tight text-daun">{{ config('app.name') }}</span>
                    <span class="block text-sm leading-tight text-tanah">Kalimantan Selatan</span>
                </span>
            </a>

            <nav class="hidden gap-6 lg:flex" aria-label="Menu utama">
                @foreach ($menu as $route => $label)
                    @php($active = request()->routeIs(Str::before($route, '.').'*'))
                    <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                       @class(['border-b-2 py-2 font-semibold hover:text-daun', 'border-daun text-daun' => $active, 'border-transparent' => ! $active])>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <button type="button" class="flex size-11 shrink-0 items-center justify-center rounded border border-garis lg:hidden"
                    @click="open = ! open" :aria-expanded="open" aria-controls="menu-mobile">
                <span class="sr-only" x-text="open ? 'Tutup menu' : 'Buka menu'">Buka menu</span>
                <x-icon name="menu" class="size-6" x-show="! open" />
                <x-icon name="tutup" class="size-6" x-show="open" x-cloak />
            </button>
        </div>

        <nav id="menu-mobile" class="border-t border-garis lg:hidden" aria-label="Menu utama" x-show="open" x-cloak>
            <ul class="wadah py-2">
                @foreach ($menu as $route => $label)
                    @php($active = request()->routeIs(Str::before($route, '.').'*'))
                    <li>
                        <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                           @class(['flex min-h-11 items-center rounded px-3 font-semibold', 'bg-daun text-white' => $active])>
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </header>

    <main id="isi" class="grow">
        @yield('content')
    </main>

    <footer class="bg-daun text-white">
        <div class="wadah grid gap-8 py-10 md:grid-cols-3">
            <div>
                <p class="font-heading text-xl font-bold">{{ config('app.name') }}</p>
                <p class="mt-2">Kampus dan kebun percobaan pertanian di Kalimantan Selatan, terbuka untuk mahasiswa, petani, dan masyarakat umum.</p>
            </div>
            <div>
                <h2 class="text-base text-padi">Kontak dan lokasi</h2>
                <address class="mt-2 space-y-1 not-italic">
                    <p>{{ $settings['address'] }}</p>
                    <p>Email: <a class="underline-offset-4 hover:underline" href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></p>
                    <p>Telepon: {{ $settings['phone'] }}</p>
                </address>
            </div>
            <nav aria-label="Menu footer">
                <h2 class="text-base text-padi">Menu</h2>
                <ul class="mt-1 grid grid-cols-2 gap-x-4">
                    @foreach ($menu as $route => $label)
                        <li><a class="inline-block py-1 underline-offset-4 hover:underline" href="{{ route($route) }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>
        <div class="wadah pb-8">
            <p class="border-t border-white/25 pt-6 text-sm">
                &copy; {{ date('Y') }} {{ config('app.name') }}. Kampus fiktif untuk proyek UAS Praktik Web.
            </p>
        </div>
    </footer>
</body>
</html>
