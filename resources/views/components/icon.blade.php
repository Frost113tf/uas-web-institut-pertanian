@props(['name'])

{{-- Ikon garis 24x24. Selalu hiasan, jadi disembunyikan dari pembaca layar. --}}
<svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('tunas') <path d="M12 21v-9M12 12c0-4-3-6-7-6 0 4 3 6 7 6ZM12 14c0-4 3-6 7-6 0 4-3 6-7 6Z" /> @break
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16" /> @break
        @case('tutup') <path d="M6 6l12 12M18 6 6 18" /> @break
        @case('kanan') <path d="M5 12h14M13 6l6 6-6 6" /> @break
        @case('kiri') <path d="M19 12H5M11 6l-6 6 6 6" /> @break
        @case('foto') <path d="M4 5h16v14H4zM4 16l5-5 4 4 3-3 4 4M15 9h.01" /> @break
        @case('pembibitan') <path d="M7 14h10l-1 7H8zM12 14V8M12 8c0-3 2-4 5-4 0 3-2 4-5 4Z" /> @break
        @case('tumbuh') <path d="M5 19c0-9 5-14 14-14 0 9-5 14-14 14ZM5 19l7-7" /> @break
        @case('siap_panen') <path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18ZM8 12l3 3 5-6" /> @break
        @case('selesai_panen') <path d="M4 5h16v4H4zM6 9v10h12V9M10 13h4" /> @break
        @case('dasbor') <path d="M4 4h7v7H4zM13 4h7v4h-7zM13 11h7v9h-7zM4 14h7v6H4z" /> @break
        @case('berita') <path d="M4 5h16v14H4zM8 9h8M8 12h8M8 15h5" /> @break
        @case('pengumuman') <path d="M4 10v4h3l9 4V6l-9 4H4ZM19 10v4M8 14l1 5" /> @break
        @case('prodi') <path d="M3 9l9-4 9 4-9 4-9-4ZM7 11v5c3 2 7 2 10 0v-5" /> @break
        @case('fasilitas') <path d="M4 20V9l8-5 8 5v11M9 20v-6h6v6M3 20h18" /> @break
        @case('pengaturan') <path d="M4 7h9M17 7h3M4 17h3M11 17h9M15 5v4M9 15v4" /> @break
        @case('pengguna') <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM5 20c1-4 4-5 7-5s6 1 7 5" /> @break
        @case('peringatan') <path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18ZM12 8v5M12 16h.01" /> @break
    @endswitch
</svg>
