# AGENTS.md

Panduan untuk agen AI (OpenCode dan Antigravity) yang bekerja di repositori ini.

## Proyek

Portal Institut Pertanian Meratus, kampus fiktif untuk UAS Praktik Web. Modul khususnya adalah **katalog komoditas kebun percobaan**.

Baca `docs/PRD.md` sebelum mengerjakan apa pun. PRD menentukan fitur, tabel, hak akses, dan kriteria selesai. Jika permintaan bertentangan dengan PRD, tanyakan dulu. Jangan menambah fitur yang tidak ada di PRD.

Pemilik proyek adalah mahasiswa yang harus menjelaskan setiap baris kode saat demo. Pilih solusi yang paling mudah dijelaskan, bukan yang paling canggih.

## Stack

| Bagian | Pilihan |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Tampilan | Blade, Tailwind CSS 4 (lewat plugin Vite), Alpine.js |
| Database lokal | MySQL 8.4 (Laragon) |
| Database online | PostgreSQL di Supabase |
| Penyimpanan gambar online | Supabase Storage (lewat protokol S3) |
| Hosting | Vercel |
| Pengujian | PHPUnit |

Jangan memakai Livewire, Inertia, React, Vue, jQuery, Bootstrap, atau paket panel admin seperti Filament. Tanyakan dulu sebelum menambah paket Composer atau npm.

## Membuat proyek Laravel (sekali saja)

Repositori ini sudah berisi `docs/`, `AGENTS.md`, dan `.gitignore`, sedangkan `composer create-project` membutuhkan folder kosong. Caranya:

1. Jalankan `composer create-project laravel/laravel laravel-tmp "13.*"`. Jangan memakai `laravel new`, karena installer global di komputer ini membutuhkan PHP 8.4.
2. Pindahkan isi `laravel-tmp` ke akar repositori, termasuk berkas berawalan titik.
3. Jangan menimpa `AGENTS.md` dan `.gitignore` milik proyek ini. Berkas `AGENTS.md` dan `CLAUDE.md` bawaan Laravel tidak dipakai.
4. Hapus `laravel-tmp`, lalu jalankan `php artisan test` untuk memastikan proyek berfungsi.

## Perintah

```
composer install && npm install    # pasang dependensi
php artisan serve                  # server Laravel
npm run dev                        # Vite saat pengembangan
npm run build                      # build aset
php artisan migrate:fresh --seed   # HANYA untuk database lokal
php artisan test                   # semua pengujian
vendor/bin/pint                    # rapikan format PHP
```

## Struktur

```
app/Enums/                      UserRole, CommodityCategory, GrowthStatus
app/Http/Controllers/           controller halaman publik
app/Http/Controllers/Admin/     controller halaman admin
app/Http/Middleware/            pemeriksaan role
app/Http/Requests/Admin/        Form Request untuk validasi
app/Models/                     model Eloquent
resources/views/layouts/        layout publik dan admin
resources/views/components/     komponen Blade yang dipakai ulang
resources/views/public/         halaman publik
resources/views/admin/          halaman admin
tests/Feature/                  pengujian T-01 sampai T-08 dari PRD
design/                         hasil ekspor Google Stitch, hanya untuk acuan
docs/                           PRD, prompt, dan tangkapan layar
```

## Aturan kode

- Nama kelas, tabel, kolom, dan variabel berbahasa Inggris. URL dan teks antarmuka berbahasa Indonesia.
- Controller tetap pendek: validasi di Form Request, relasi dan scope di model.
- Gunakan route bernama, contoh: `komoditas.index`, `admin.komoditas.store`.
- Halaman publik mencari data berdasarkan `slug`, halaman admin berdasarkan `id`.
- Slug dibuat otomatis dari nama atau judul dan harus unik. Slug tidak berubah saat judul diubah, supaya tautan lama tetap berfungsi.
- Semua daftar memakai `paginate()` dan `withQueryString()`.
- Muat relasi dengan `with()` jika dipakai di dalam perulangan.
- Bagian tampilan yang dipakai lebih dari sekali dijadikan komponen Blade.
- Gunakan Alpine.js hanya untuk interaksi kecil: menu mobile, konfirmasi hapus, pratinjau foto.
- Tulis komentar hanya untuk menjelaskan alasan yang tidak terlihat dari kodenya.

### Harus berjalan di MySQL dan PostgreSQL

- Pakai Eloquent atau query builder. Hindari SQL mentah.
- Untuk pencarian, pakai `whereLike()`, bukan `where('name', 'like', ...)`. Di PostgreSQL, `like` membedakan huruf besar dan kecil.
- Simpan pilihan tetap sebagai kolom `string` dengan cast ke PHP enum, bukan kolom `enum`.
- Jangan mengubah migration yang sudah dijalankan di Supabase. Buat migration baru.

### Gambar

- Simpan lewat `Storage` memakai disk dari konfigurasi. Jangan menulis nama disk langsung di controller.
- Simpan path berkas di database, bukan URL lengkap.
- Terima JPG, PNG, dan WebP, maksimal 2 MB.
- Hapus berkas lama saat gambar diganti atau datanya dihapus.

## Hak akses

- `admin`: semua modul.
- `editor`: dasbor, berita, pengumuman, dan komoditas. Modul lain harus menghasilkan 403.
- Lindungi route dengan middleware `auth` dan middleware role. Menyembunyikan menu tidak menggantikan pemeriksaan di server.
- Tidak ada pendaftaran akun untuk umum.

## Tampilan

- Ikuti `design/` untuk tata letak, dan `docs/prompt-desain.md` untuk warna, huruf, dan elemen khas.
- Tulis gaya untuk layar kecil dulu, lalu perbesar dengan `md:` dan `lg:`.
- Harus rapi pada lebar 360 px dan 1366 px, tanpa geser ke samping.
- Gunakan elemen HTML yang tepat (`header`, `nav`, `main`, `button`), beri label pada setiap input, dan teks alternatif pada setiap gambar.
- Tampilkan pesan yang jelas untuk daftar kosong dan kesalahan formulir.

## Keamanan

- Jangan menulis API key, password, atau isi `.env` di kode, dokumen, prompt, atau commit.
- Variabel baru ditambahkan ke `.env.example` tanpa nilai rahasia.
- Jangan memakai `{!! !!}` untuk isi yang berasal dari pengguna.
- Jangan memasukkan `role` ke mass assignment dari data formulir yang belum divalidasi.
- Jangan menjalankan `migrate:fresh`, `db:wipe`, atau perintah penghapus data lain pada database Supabase.

## Cara kerja

1. Kerjakan satu modul dalam satu waktu. Sebutkan berkas yang akan diubah sebelum mulai.
2. Setelah selesai, jalankan `php artisan test` dan laporkan hasilnya apa adanya, termasuk yang gagal.
3. Jangan mengubah atau menghapus pengujian supaya lolos. Perbaiki kodenya.
4. Jelaskan secara singkat apa yang dibuat dan alasannya, supaya pemilik proyek dapat mempelajarinya.
5. Buat commit kecil dengan pesan yang jelas, hanya setelah pemilik proyek setuju.

Prompt utama disimpan sebagai bukti ujian: `docs/prompt-desain.md`, `docs/prompt-frontend.md`, dan `docs/prompt-backend.md`.

## Selesai berarti

- Sesuai PRD, termasuk hak akses.
- Validasi berjalan di server.
- `php artisan test` lolos.
- Tampilan sudah diperiksa pada 360 px dan 1366 px.
- Tidak ada rahasia di dalam perubahan.
