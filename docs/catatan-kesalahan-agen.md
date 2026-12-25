# Catatan kesalahan agen dan perbaikannya

Kesalahan yang benar-benar terjadi selama pengerjaan 24 dan 25 Desember 2026. Agen yang dipakai: Google Stitch (desain), Antigravity (MCP dan ekspor), dan Claude Code (kode dan pengujian).

## Desain (Google Stitch)

| No | Kesalahan | Cara ketahuan | Perbaikan |
|---|---|---|---|
| 1 | Jahe Merah berkategori "Biofarmaka" di Beranda, tetapi "Tanaman obat" di Katalog. Alamat di footer mobile berbeda dari desktop. | Membandingkan layar satu per satu | Revisi 1 di `docs/prompt-desain.md` |
| 2 | Muncul role "Pengelola Konten", padahal PRD hanya punya Admin dan Editor. Contoh kesalahan formulir menolak luas 0. | Mencocokkan layar admin dengan PRD | Revisi 2 |
| 3 | Separuh kartu deskripsi di Detail Komoditas kosong | Melihat hasil desktop | Revisi 3 |
| 4 | Beberapa foto memuat nama lembaga lain, seperti UNLAM, UGM, dan IPB | Memeriksa tulisan di papan dan baju sebelum foto dipasang | Bagian itu dipotong. Foto utama diganti, dan foto perpustakaan tidak dipakai. |

Keadaan sebelum revisi ada di `docs/screenshots/stitch/sebelum-revisi/`.

## MCP (Antigravity)

| No | Kesalahan | Cara ketahuan | Perbaikan |
|---|---|---|---|
| 5 | Agen menjawab bahwa MCP Stitch belum tersedia | Prompt daftar proyek tidak menghasilkan daftar | Plugin Stitch Design dipasang dan API key dimasukkan. Buktinya di `docs/screenshots/setup/`. |
| 6 | Agen tidak dapat menulis ke `design/` karena folder itu di luar sandbox | Ekspor berhenti dan meminta izin | Izin diberikan satu kali, hanya untuk ekspor itu |

## Kode (Claude Code)

| No | Kesalahan | Cara ketahuan | Perbaikan | Berkas |
|---|---|---|---|---|
| 7 | Editor yang membuka data milik modul admin mendapat 404, bukan 403, jika datanya tidak ada. Laravel mencari datanya sebelum memeriksa role. | Feature test gagal: "Expected 403 but received 404" | Pemeriksaan role didahulukan | `bootstrap/app.php` |
| 8 | Formulir tambah memuat gambar pratinjau yang rusak, karena elemen gambarnya sudah ada sebelum foto dipilih | Pemeriksaan gambar di browser menemukan 1 gambar rusak | Elemen gambar baru dibuat setelah ada foto, memakai `x-if` | `resources/views/components/form/image.blade.php` |
| 9 | Formulir tambah menampilkan "Kosongkan jika tidak ingin mengganti foto", padahal belum ada foto | Melihat tangkapan layar formulir | Kalimat itu hanya tampil saat data sudah punya foto | `resources/views/components/form/image.blade.php` |
| 10 | Daftar berita di admin menampilkan berita tertua di atas | Melihat tangkapan layar daftar berita | Seeder menyimpan data contoh dengan urutan terbalik, supaya yang terbaru mendapat id terbesar | `database/seeders/DatabaseSeeder.php` |
| 11 | Pengujian halaman publik gagal setelah halaman memakai database, karena tabelnya belum dibuat | `php artisan test` | Ditambah `RefreshDatabase` dan seeder di penyiapan uji. Isi pernyataan ujinya tidak diubah. | `tests/Feature/PublicPagesTest.php`, `tests/Feature/ExampleTest.php` |
| 12 | Menyimpan data dengan foto menghasilkan 500 di versi online, padahal berhasil di komputer lokal. Vercel tidak meneruskan `AWS_ACCESS_KEY_ID` dan `AWS_SECRET_ACCESS_KEY` ke dalam kontainer. | Uji unggah foto di alamat online, lalu membaca log Vercel: "Could not load credentials". Gambar: `docs/screenshots/online/13-kesalahan-500-sebelum-perbaikan.png` | Nama variabelnya diganti menjadi `S3_ACCESS_KEY` dan `S3_SECRET_KEY` | `config/filesystems.php`, `.env.example` |

## Pelajaran

- Desain dari agen perlu dicocokkan lagi dengan PRD, terutama nama role, kategori, dan aturan data.
- Pengujian menemukan kesalahan yang tidak terlihat di layar (nomor 7).
- Pemeriksaan di browser menemukan kesalahan yang tidak tertangkap pengujian (nomor 8 sampai 10).
- Aplikasi yang lancar di komputer lokal tetap perlu diuji di alamat online (nomor 12).
