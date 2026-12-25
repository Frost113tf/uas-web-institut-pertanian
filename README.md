# Portal Institut Pertanian Meratus

Portal kampus fiktif untuk UAS Praktik Web, project nomor 8 (Institut pertanian). Modul khususnya adalah **katalog komoditas kebun percobaan**.

## Fitur

- **Halaman publik:** beranda, profil, berita, pengumuman, program studi, fasilitas, dan katalog komoditas dengan pencarian serta filter kategori dan status tanam.
- **Halaman admin:** kelola berita, pengumuman, komoditas, program studi, fasilitas, pengaturan situs, dan pengguna.
- **Dua role:** `admin` membuka semua modul. `editor` hanya dasbor, berita, pengumuman, dan komoditas; modul lain menghasilkan 403.

## Teknologi

Laravel 13, Blade, Tailwind CSS 4, Alpine.js, dan MySQL 8.4. Versi online memakai PostgreSQL di Supabase dan Vercel, dan belum dipasang. Daftar lengkap ada di [libraries.txt](libraries.txt).

## Menjalankan di komputer lokal

Dibutuhkan PHP 8.3, Composer, Node.js, dan MySQL.

1. Pasang dependensi: `composer install`, lalu `npm install`.
2. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`.
3. Buat database `institut_meratus`. Sesuaikan `DB_PORT` di `.env` dengan port MySQL di komputermu.
4. Isi `SEED_ADMIN_PASSWORD` dan `SEED_EDITOR_PASSWORD` di `.env` untuk akun awal.
5. Buat tabel dan data awal: `php artisan migrate --seed`.
6. Hubungkan folder foto: `php artisan storage:link`.
7. Bangun aset: `npm run build`.
8. Jalankan `php artisan serve`, lalu buka http://localhost:8000. Halaman login ada di `/login`.

## Pengujian

```
php artisan test
```

Ada 74 pengujian. T-01 sampai T-08 dari PRD ada di `tests/Feature/AccessTest.php` dan `tests/Feature/CommodityTest.php`.

## Dokumentasi dan bukti tugas

| Tugas | Bukti |
|---|---|
| 1. PRD | [docs/PRD.md](docs/PRD.md) |
| 2. AGENTS.md dan prompt desain | [AGENTS.md](AGENTS.md), [docs/prompt-desain.md](docs/prompt-desain.md) |
| 3 dan 4. Desain Google Stitch | [docs/screenshots/stitch](docs/screenshots/stitch), catatan revisi di [docs/prompt-desain.md](docs/prompt-desain.md) |
| 5. API key Stitch | [status tersambung](docs/screenshots/setup/01-stitch-api-key-tersambung.png) |
| 6. MCP dan ekspor desain | [docs/prompt-mcp-stitch.md](docs/prompt-mcp-stitch.md), [design](design), [daftar proyek](docs/screenshots/setup/03-mcp-stitch-daftar-proyek.png) |
| 7. OpenCode dan Laravel | [versi OpenCode, Laravel, dan Git](docs/screenshots/setup/02-opencode-laravel-git.png) |
| 8. Frontend | [docs/prompt-frontend.md](docs/prompt-frontend.md), [docs/screenshots/frontend](docs/screenshots/frontend) |
| 9. Backend | [docs/prompt-backend.md](docs/prompt-backend.md), [docs/screenshots/backend](docs/screenshots/backend), [hasil pengujian](docs/screenshots/backend/19-hasil-pengujian.png) |
| 10 sampai 12. Supabase dan Vercel | Belum dikerjakan |

Dokumen pendukung: [diagram sistem](docs/diagram.md) dan [catatan kesalahan agen](docs/catatan-kesalahan-agen.md).
