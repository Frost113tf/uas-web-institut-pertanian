@php
    $menu = [
        ['admin.dasbor', 'admin.dasbor', 'Dasbor', 'dasbor', false],
        ['admin.berita.index', 'admin.berita.*', 'Berita', 'berita', false],
        ['admin.pengumuman.index', 'admin.pengumuman.*', 'Pengumuman', 'pengumuman', false],
        ['admin.komoditas.index', 'admin.komoditas.*', 'Komoditas', 'tunas', false],
        ['admin.program-studi.index', 'admin.program-studi.*', 'Program studi', 'prodi', true],
        ['admin.fasilitas.index', 'admin.fasilitas.*', 'Fasilitas', 'fasilitas', true],
        ['admin.pengaturan.edit', 'admin.pengaturan.*', 'Pengaturan', 'pengaturan', true],
        ['admin.pengguna.index', 'admin.pengguna.*', 'Pengguna', 'pengguna', true],
    ];
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Pengelola Situs</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen lg:grid lg:grid-cols-[15rem_minmax(0,1fr)]">
    <a href="#isi" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-20 focus:rounded focus:bg-white focus:px-4 focus:py-2">
        Lewati ke isi
    </a>

    <aside class="border-b border-garis bg-white lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto lg:border-b-0 lg:border-r"
           x-data="{ open: false }" @keydown.escape.window="open = false">
        <div class="flex items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('admin.dasbor') }}" class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-sm bg-daun text-white">
                    <x-icon name="tunas" class="size-6" />
                </span>
                <span>
                    <span class="block font-heading text-lg font-bold leading-tight text-daun">IP Meratus</span>
                    <span class="block text-sm leading-tight text-tanah">Pengelola Situs</span>
                </span>
            </a>
            <button type="button" class="flex size-11 shrink-0 items-center justify-center rounded border border-garis lg:hidden"
                    @click="open = ! open" :aria-expanded="open" aria-controls="menu-admin">
                <span class="sr-only" x-text="open ? 'Tutup menu' : 'Buka menu'">Buka menu</span>
                <x-icon name="menu" class="size-6" x-show="! open" />
                <x-icon name="tutup" class="size-6" x-show="open" x-cloak />
            </button>
        </div>

        <nav id="menu-admin" aria-label="Menu admin" class="px-3 pb-4 max-lg:hidden" :class="{ 'max-lg:hidden': ! open }">
            <ul class="space-y-1">
                @foreach ($menu as [$route, $pattern, $label, $icon, $adminOnly])
                    {{-- Hanya merapikan menu. Pemeriksaan hak akses ada di middleware role. --}}
                    @continue($adminOnly && ! $user->isAdmin())
                    @php($active = request()->routeIs($pattern))
                    <li>
                        <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                           @class(['flex min-h-11 items-center gap-3 rounded px-3 font-semibold', 'bg-daun text-white' => $active, 'hover:bg-latar' => ! $active])>
                            <x-icon :name="$icon" class="size-5" /> {{ $label }}
                        </a>
                    </li>
                @endforeach
                <li class="border-t border-garis pt-1">
                    <a href="{{ route('beranda') }}" class="flex min-h-11 items-center gap-3 rounded px-3 font-semibold text-daun hover:bg-latar">
                        <x-icon name="kiri" class="size-5" /> Lihat situs
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <div>
        <header class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 border-b border-garis bg-white px-4 py-3 md:px-6">
            <h1 class="text-xl md:text-2xl">@yield('title')</h1>
            <div class="flex items-center gap-3">
                <span class="text-sm font-semibold">{{ $user->name }}</span>
                <span class="rounded-sm bg-[#dff2dd] px-2 py-1 text-sm font-semibold text-daun">{{ $user->role->label() }}</span>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="tombol tombol-garis px-3">Keluar</button>
                </form>
            </div>
        </header>

        <main id="isi" class="max-w-6xl p-4 md:p-6">
            @foreach (['success' => 'border-daun bg-[#dff2dd] text-daun', 'error' => 'border-bahaya bg-white text-bahaya'] as $type => $color)
                @if (session($type))
                    <p role="status" class="mb-6 flex items-center gap-2 rounded border px-4 py-3 font-semibold {{ $color }}">
                        <x-icon :name="$type === 'success' ? 'siap_panen' : 'peringatan'" class="size-5 shrink-0" /> {{ session($type) }}
                    </p>
                @endif
            @endforeach

            @yield('content')
        </main>
    </div>
</body>
</html>
