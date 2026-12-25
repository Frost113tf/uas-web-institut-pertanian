# PRD: Portal Institut Pertanian Meratus

| | |
|---|---|
| Proyek | UAS Praktik Web, project nomor 8 (Institut pertanian) |
| Modul khusus | Katalog komoditas kebun percobaan (`commodities`) |
| Penyusun | Gusti Muhammad Akmal Kesuma, NIM C030325122 |
| Versi | 1.0, 24 Desember 2026 |
| Batas pengumpulan | 29 Desember 2026 |

> Institut Pertanian Meratus adalah kampus fiktif untuk keperluan ujian. Semua nama orang, alamat, nomor telepon, dan data komoditas di dalam aplikasi adalah data contoh.

## 1. Latar belakang dan tujuan

Kampus pertanian biasanya punya kebun percobaan, tetapi informasi tentang tanaman di dalamnya jarang bisa dilihat dari luar. Portal ini menggabungkan profil kampus dengan katalog komoditas kebun, sehingga pengunjung bisa tahu tanaman apa yang ditanam, di blok mana, dan sedang dalam tahap apa.

Tujuan:

1. Pengunjung menemukan informasi kampus, berita, dan pengumuman tanpa perlu login.
2. Pengunjung dapat mencari dan menyaring komoditas kebun percobaan.
3. Pengelola dapat memperbarui semua konten lewat halaman admin tanpa mengubah kode.
4. Aplikasi berjalan di internet (Vercel dan Supabase), bukan hanya di laptop.

## 2. Pengguna

| Pengguna | Kebutuhan utama | Login |
|---|---|---|
| Pengunjung (calon mahasiswa, mahasiswa, petani, umum) | Membaca profil, berita, pengumuman, prodi, fasilitas, dan katalog komoditas | Tidak |
| Editor (staf humas atau staf kebun) | Mengelola berita, pengumuman, dan komoditas | Ya |
| Admin | Mengelola semua modul, termasuk pengguna dan pengaturan situs | Ya |

Tidak ada pendaftaran akun untuk umum. Akun hanya dibuat oleh admin.

## 3. Fitur publik

| Kode | Halaman | URL | Isi |
|---|---|---|---|
| P-01 | Beranda | `/` | Hero, sambutan rektor (ringkas), komoditas pilihan, 3 berita terbaru, 3 pengumuman terbaru, program studi, fasilitas |
| P-02 | Profil | `/profil` | Sambutan rektor lengkap, visi, misi |
| P-03 | Daftar berita | `/berita` | Kartu berita, 9 per halaman, terbaru di atas |
| P-04 | Detail berita | `/berita/{slug}` | Judul, tanggal, penulis, gambar, isi |
| P-05 | Daftar pengumuman | `/pengumuman` | Daftar bertanggal, 10 per halaman |
| P-06 | Detail pengumuman | `/pengumuman/{slug}` | Judul, tanggal, masa berlaku, isi |
| P-07 | Daftar program studi | `/program-studi` | Nama, jenjang, akreditasi |
| P-08 | Detail program studi | `/program-studi/{slug}` | Deskripsi, ketua prodi, dan komoditas yang dikelola prodi tersebut |
| P-09 | Fasilitas | `/fasilitas` | Nama, foto, deskripsi |
| **P-10** | **Katalog komoditas** | `/komoditas` | Pencarian, filter, kartu komoditas, 12 per halaman |
| **P-11** | **Detail komoditas** | `/komoditas/{slug}` | Data lengkap satu komoditas |

Setiap halaman publik memakai header (navigasi) dan footer (alamat, kontak, tautan) yang sama. Pada layar kecil, navigasi menjadi menu yang dibuka dengan tombol.

### Aturan tampil

- Berita, pengumuman, dan komoditas hanya tampil di halaman publik jika sudah diterbitkan. Membuka slug yang masih draf menghasilkan 404.
- Berita dengan tanggal terbit di masa depan belum ditampilkan.
- Pengumuman yang melewati masa berlaku tidak muncul di daftar maupun beranda, tetapi tautan langsungnya tetap terbuka dengan tanda "Sudah berakhir".
- Daftar yang kosong menampilkan pesan yang jelas, bukan halaman kosong.

## 4. Modul khusus: katalog komoditas kebun percobaan

### 4.1 Cerita pengguna

- Sebagai pengunjung, saya ingin mencari "padi" agar langsung melihat semua komoditas padi di kebun.
- Sebagai pengunjung, saya ingin menyaring komoditas yang siap panen agar tahu apa yang bisa dilihat saat berkunjung.
- Sebagai staf kebun, saya ingin mengubah status tanaman agar katalog sesuai keadaan kebun.

### 4.2 Fitur publik

- **Pencarian** berdasarkan nama, nama latin, dan varietas. Tidak membedakan huruf besar dan kecil.
- **Filter kategori** dan **filter status tanam**. Keduanya dapat digabung dengan pencarian.
- Kata kunci dan filter disimpan di URL (contoh: `/komoditas?q=padi&kategori=pangan&status=siap_panen`) dan tetap terbawa saat pindah halaman.
- **Kartu** menampilkan foto, nama, nama latin, kategori, blok kebun, dan status tanam.
- **Detail** menampilkan semua data pada 4.3, prodi pengelola, dan maksimal 3 komoditas lain dari kategori yang sama.

### 4.3 Data komoditas

| Data | Wajib | Aturan |
|---|---|---|
| Nama | Ya | Maksimal 150 karakter |
| Slug | Otomatis | Dibuat dari nama, unik |
| Nama latin | Tidak | Maksimal 150 karakter, ditampilkan miring |
| Varietas | Tidak | Maksimal 100 karakter |
| Kategori | Ya | Salah satu dari pilihan kategori |
| Blok kebun | Ya | Maksimal 20 karakter, contoh: `A-03` |
| Luas tanam (m²) | Tidak | Angka, minimal 0 |
| Musim tanam | Tidak | Maksimal 100 karakter, contoh: "Oktober sampai Maret" |
| Tanggal tanam | Tidak | Tanggal valid |
| Perkiraan panen | Tidak | Tanggal, tidak boleh sebelum tanggal tanam |
| Status tanam | Ya | Salah satu dari pilihan status |
| Deskripsi | Ya | Teks |
| Foto | Tidak | JPG, PNG, atau WebP, maksimal 2 MB |
| Prodi pengelola | Tidak | Harus ada di tabel program studi |
| Diterbitkan | Ya | Ya atau tidak |

Pilihan kategori: `pangan` (Tanaman pangan), `hortikultura` (Hortikultura), `perkebunan` (Perkebunan), `biofarmaka` (Tanaman obat).

Pilihan status tanam: `pembibitan` (Pembibitan), `tumbuh` (Masa tumbuh), `siap_panen` (Siap panen), `selesai_panen` (Selesai panen).

### 4.4 Fitur admin

Admin dan editor dapat melihat daftar (dengan pencarian dan paginasi), menambah, mengubah, menghapus, mengunggah foto, serta menerbitkan atau menyembunyikan komoditas.

## 5. Fitur admin

| Kode | Modul | URL | Keterangan |
|---|---|---|---|
| A-01 | Login dan logout | `/login` | Email dan password. Maksimal 5 percobaan gagal per menit |
| A-02 | Dasbor | `/admin` | Jumlah berita, pengumuman, komoditas, dan komoditas per status |
| A-03 | Berita | `/admin/berita` | CRUD, gambar, draf atau terbit |
| A-04 | Pengumuman | `/admin/pengumuman` | CRUD, masa berlaku, draf atau terbit |
| **A-05** | **Komoditas** | `/admin/komoditas` | CRUD, lihat bagian 4.4 |
| A-06 | Program studi | `/admin/program-studi` | CRUD |
| A-07 | Fasilitas | `/admin/fasilitas` | CRUD, urutan tampil |
| A-08 | Pengaturan situs | `/admin/pengaturan` | Teks hero, sambutan, visi, misi, alamat, kontak |
| A-09 | Pengguna | `/admin/pengguna` | CRUD akun dan role |

Semua daftar admin memakai paginasi 10 baris. Menghapus data selalu meminta konfirmasi. Setelah menyimpan atau menghapus, muncul pesan berhasil.

## 6. Hak akses

| Modul | Pengunjung | Editor | Admin |
|---|---|---|---|
| Halaman publik | Lihat | Lihat | Lihat |
| Dasbor | - | Ya | Ya |
| Berita | - | CRUD | CRUD |
| Pengumuman | - | CRUD | CRUD |
| Komoditas | - | CRUD | CRUD |
| Program studi | - | Ditolak (403) | CRUD |
| Fasilitas | - | Ditolak (403) | CRUD |
| Pengaturan situs | - | Ditolak (403) | Ubah |
| Pengguna | - | Ditolak (403) | CRUD |

Aturan tambahan:

- Pengunjung yang membuka `/admin` diarahkan ke `/login`.
- Pembatasan dilakukan di server lewat middleware. Menyembunyikan menu saja tidak cukup.
- Admin tidak dapat menghapus akunnya sendiri atau menurunkan role-nya sendiri, supaya selalu ada admin yang bisa masuk.

## 7. Data

Tujuh tabel utama termasuk `users`. Semua tabel memiliki `id`, `created_at`, dan `updated_at`.

| Tabel | Kolom |
|---|---|
| `users` | name, email (unik), password, role (`admin` atau `editor`) |
| `posts` | user_id, title, slug (unik), excerpt, body, image_path, is_published, published_at |
| `announcements` | user_id, title, slug (unik), body, is_published, published_at, expires_at |
| `study_programs` | name, slug (unik), level, accreditation, head_name, description |
| `facilities` | name, description, image_path, sort_order |
| **`commodities`** | study_program_id, name, slug (unik), latin_name, variety, category, garden_block, area_m2, planting_season, planted_at, harvest_estimate_at, growth_status, description, image_path, is_published |
| `settings` | key (unik), value |

```mermaid
erDiagram
    users |o--o{ posts : menulis
    users |o--o{ announcements : membuat
    study_programs |o--o{ commodities : mengelola
    facilities
    settings
```

Aturan relasi:

- `posts.user_id` dan `announcements.user_id` boleh kosong. Jika akun dihapus, kontennya tetap ada.
- `commodities.study_program_id` boleh kosong. Jika prodi dihapus, komoditasnya tetap ada tanpa prodi pengelola.
- `category`, `growth_status`, dan `role` disimpan sebagai string dan dibatasi oleh PHP enum, supaya berperilaku sama di MySQL dan PostgreSQL.
- Slug yang sudah dipakai diberi akhiran angka, contoh: `padi-ciherang-2`.

Data awal (seeder): 1 admin, 1 editor, 4 program studi, 4 fasilitas, 6 berita, 4 pengumuman, 16 komoditas (semua kategori dan status terwakili), dan isi pengaturan situs. Password akun awal dibaca dari `.env`, tidak ditulis di kode.

## 8. Kebutuhan teknis

- **Stack:** Laravel 13, Blade, Tailwind CSS, Alpine.js.
- **Database:** MySQL di lokal, PostgreSQL di Supabase untuk versi online. Query harus berjalan di keduanya.
- **Gambar:** disk lokal saat pengembangan, Supabase Storage saat online. Berkas di server Vercel tidak bertahan, jadi unggahan tidak boleh disimpan di sana.
- **Supabase:** Data API dinonaktifkan. Hanya Laravel yang mengakses database.
- **Validasi:** semua formulir divalidasi di server dengan Form Request. Pesan kesalahan berbahasa Indonesia.
- **Keamanan:** password di-hash, formulir memakai token CSRF, keluaran di-escape oleh Blade, dan rahasia hanya ada di `.env` atau Environment Variables Vercel.
- **Tampilan:** rapi pada lebar 360 px dan 1366 px, tanpa geser ke samping.
- **Aksesibilitas:** gambar punya teks alternatif, setiap input punya label, dan menu dapat dipakai dengan keyboard.
- **Bahasa:** seluruh antarmuka berbahasa Indonesia.

## 9. Kriteria selesai

### Pengujian otomatis (`php artisan test`)

| Kode | Yang dibuktikan |
|---|---|
| T-01 | Editor mendapat 403 saat membuka `/admin/pengguna` |
| T-02 | Admin dapat membuka `/admin/pengguna` |
| T-03 | Pengunjung diarahkan ke `/login` saat membuka `/admin` |
| T-04 | Editor dapat menambah komoditas, dan datanya tersimpan dengan slug |
| T-05 | Komoditas dengan data tidak valid ditolak dan tidak tersimpan |
| T-06 | Dua komoditas dengan nama sama mendapat slug berbeda |
| T-07 | Pencarian dan filter katalog hanya menampilkan komoditas yang cocok |
| T-08 | Komoditas yang belum diterbitkan tidak tampil di publik dan menghasilkan 404 |

### Pemeriksaan manual

Semua butir sudah diperiksa pada 25 Desember 2026, di versi lokal dan versi online (https://uas-institut-pertanian.vercel.app). Tambah, ubah, dan hapus pengguna baru diperiksa di versi lokal.

- [x] Semua halaman P-01 sampai P-11 terbuka dan berisi data.
- [x] CRUD semua modul admin berfungsi, termasuk unggah dan ganti foto.
- [x] Hak akses sesuai tabel bagian 6.
- [x] Tampilan rapi pada 360 px dan 1366 px.
- [x] `migrate --seed` berhasil di MySQL dan PostgreSQL.
- [x] Gambar yang diunggah di versi online tersimpan di Supabase Storage.
- [x] Data API Supabase nonaktif.
- [x] URL Vercel dapat dibuka tanpa login, dan admin dapat login di sana.
- [x] Tidak ada `.env`, API key, atau password di riwayat GitHub.

## 10. Di luar cakupan

Supaya selesai tepat waktu, versi ini tidak mencakup pendaftaran mahasiswa baru, pendaftaran akun umum, reset password lewat email, penjualan hasil kebun, komentar, multibahasa, dan aplikasi mobile.
