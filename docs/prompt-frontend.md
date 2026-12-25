# Prompt frontend

Prompt ini disusun dari `docs/PRD.md` bagian 3 dan 4.2 untuk membangun halaman publik P-01 sampai P-11.

Prompt disusun oleh Claude Code dari PRD, lalu dikerjakan oleh Claude Code dalam sesi yang sama pada 25 Desember 2026, atas permintaan pemilik proyek.

Urutannya dari bagian yang dipakai semua halaman ke halaman satu per satu. Database, login, dan admin dikerjakan lewat `docs/prompt-backend.md`.

## Prompt 1: dasar tampilan

```text
Baca AGENTS.md dan docs/PRD.md bagian 3, 4, dan 8. Ikuti tata letak di design/ dan docs/screenshots/stitch/, serta warna dan huruf di docs/prompt-desain.md.

Buat dasar tampilan halaman publik:
1. Tema Tailwind 4 di resources/css/app.css: warna daun, padi, tanah, latar, dan teks. Huruf Bitter untuk judul dan Source Sans 3 untuk isi, dimuat lewat plugin Vite supaya disajikan dari server sendiri.
2. Layout resources/views/layouts/public.blade.php: header dengan 7 menu, penanda menu yang aktif, dan footer berisi alamat, kontak, dan tautan menu.
3. Menu mobile dengan Alpine.js: dibuka dengan tombol, ditutup dengan tombol yang sama atau Escape, dan dapat dipakai dengan keyboard.
4. Komponen Blade untuk bagian yang berulang: kartu komoditas, label blok kebun, status tanam (teks dan ikon), foto dengan tampilan pengganti, judul halaman, remah roti, isi teks, pesan kosong, dan paginasi.

Tulis gaya untuk layar kecil dulu. Tidak boleh ada geser ke samping pada 360px. Jangan memasang paket selain alpinejs.
```

## Prompt 2: data contoh

```text
Database belum dibuat. Siapkan data contoh sesuai PRD bagian 7 supaya halaman publik dapat diisi dan diuji:

1. Simpan sebagai array PHP di database/data/: 4 program studi, 4 fasilitas, 6 berita, 4 pengumuman (satu sudah berakhir), 16 komoditas (semua kategori dan status terwakili), dan pengaturan situs. Nama kuncinya sama dengan nama kolom di PRD, supaya berkas ini dipakai lagi oleh seeder.
2. Buat enum CommodityCategory dan GrowthStatus dengan nilai dan label dari PRD bagian 4.3.
3. Buat satu kelas App\Support\SampleData yang membaca berkas tersebut. Kelas ini dihapus setelah controller memakai model Eloquent.
```

## Prompt 3: katalog komoditas (P-10 dan P-11)

```text
Buat halaman katalog dan detail komoditas sesuai PRD bagian 4.2.

Katalog (/komoditas): pencarian pada nama, nama latin, dan varietas tanpa membedakan huruf besar dan kecil; filter kategori dan status tanam yang dapat digabung; 12 kartu per halaman; jumlah hasil; dan pesan "Tidak ada komoditas yang cocok" dengan tombol "Hapus filter". Kata kunci dan filter memakai parameter q, kategori, dan status, dan tetap terbawa saat pindah halaman. Nilai filter yang tidak dikenal diabaikan.

Detail (/komoditas/{slug}): foto dengan label blok, status, tabel data, deskripsi, prodi pengelola yang dapat diklik, dan maksimal 3 komoditas lain dari kategori yang sama. Data yang kosong tidak ditampilkan. Komoditas yang belum diterbitkan atau tidak ada menghasilkan 404.
```

## Prompt 4: beranda dan halaman lainnya (P-01 sampai P-09)

```text
Buat halaman publik lainnya dengan layout dan komponen yang sudah ada:

- Beranda: hero, 4 komoditas, sambutan ringkas, 3 berita terbaru, 3 pengumuman terbaru, program studi, dan fasilitas.
- Profil: sambutan lengkap, visi, misi.
- Berita: 9 per halaman, terbaru di atas. Berita dengan tanggal terbit di masa depan tidak tampil dan detailnya 404.
- Pengumuman: 10 per halaman. Yang melewati masa berlaku tidak ada di daftar dan beranda, tetapi tautan langsungnya terbuka dengan tanda "Sudah berakhir".
- Program studi: daftar dan detail, termasuk komoditas yang dikelola.
- Fasilitas: foto, nama, deskripsi.
- Halaman 404 berbahasa Indonesia.

Controller tetap pendek dan route memakai nama, contoh: komoditas.index. Tampilkan pesan yang jelas untuk daftar kosong.
```

## Prompt 5: pemeriksaan

```text
Periksa hasilnya:
1. Tulis feature test untuk halaman publik: semua halaman terbuka, pencarian dan filter digabung, filter terbawa saat pindah halaman, slug yang tidak ada atau belum terbit menghasilkan 404, dan pengumuman yang berakhir.
2. Jalankan php artisan test dan vendor/bin/pint. Laporkan hasilnya apa adanya.
3. Buka setiap halaman pada lebar 360px dan 1366px. Pastikan tidak ada geser ke samping, lalu simpan tangkapan layarnya di docs/screenshots/frontend/.
```
