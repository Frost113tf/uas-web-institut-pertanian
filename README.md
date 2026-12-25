# Portal Institut Pertanian Meratus

Portal kampus fiktif untuk UAS Praktik Web, project nomor 8 (Institut pertanian). Modul khususnya adalah **katalog komoditas kebun percobaan**.

**Versi online:** https://uas-institut-pertanian.vercel.app

## Fitur

- **Halaman publik:** beranda, profil, berita, pengumuman, program studi, fasilitas, dan katalog komoditas dengan pencarian serta filter kategori dan status tanam.
- **Halaman admin:** kelola berita, pengumuman, komoditas, program studi, fasilitas, pengaturan situs, dan pengguna.
- **Dua role:** `admin` membuka semua modul. `editor` hanya dasbor, berita, pengumuman, dan komoditas; modul lain menghasilkan 403.

## Teknologi

Laravel 13, Blade, Tailwind CSS 4, Alpine.js, dan MySQL 8.4. Versi online berjalan di Vercel, dengan PostgreSQL dan penyimpanan foto di Supabase. Daftar lengkap ada di [libraries.txt](libraries.txt).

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

## Memasang versi online

1. Buat proyek Supabase, matikan Data API, dan buat bucket publik di Storage.
2. Isi `.env.supabase` mengikuti catatan di `.env.example`. Berkas ini diabaikan Git.
3. Buat tabel dan data awal: `php artisan migrate --seed --force --env=supabase`.
4. Impor repositori ini ke Vercel dengan preset **Services**, supaya `vercel.json` dan `Dockerfile.vercel` terbaca.
5. Isi Environment Variables di Vercel dengan nilai yang sama, tanpa baris `SEED_`, lalu deploy. Setiap push ke `main` memasang versi baru.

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
| 10. Supabase | [dashboard](docs/screenshots/online/01-supabase-dashboard.png), [Data API nonaktif](docs/screenshots/online/02-data-api-nonaktif.png) |
| 11. Database dan foto online | [migrate --seed](docs/screenshots/online/03-migrate-seed-supabase.png), [tabel](docs/screenshots/online/04-table-editor.png), [Storage](docs/screenshots/online/05-storage-foto.png) |
| 12. Vercel | https://uas-institut-pertanian.vercel.app, [deployment](docs/screenshots/online/06-vercel-deploy.png), [docs/screenshots/online](docs/screenshots/online) |

Dokumen pendukung: [diagram sistem](docs/diagram.md) dan [catatan kesalahan agen](docs/catatan-kesalahan-agen.md).
