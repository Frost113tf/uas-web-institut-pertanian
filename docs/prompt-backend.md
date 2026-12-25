# Prompt backend

Prompt ini disusun dari `docs/PRD.md` bagian 4 sampai 9 untuk membangun database, login, hak akses, dan halaman admin.

Prompt disusun oleh Claude Code dari PRD, lalu dikerjakan oleh Claude Code dalam sesi yang sama pada 25 Desember 2026, atas permintaan pemilik proyek.

Urutannya mengikuti ketergantungan: tabel dulu, lalu halaman publik, login, halaman admin, dan pengujian.

## Prompt 1: tabel, model, dan data awal

```text
Baca AGENTS.md dan docs/PRD.md bagian 4.3 dan 7. Buat database untuk Portal Institut Pertanian Meratus. Harus berjalan di MySQL dan PostgreSQL.

1. Migration untuk posts, announcements, study_programs, facilities, commodities, dan settings, serta kolom role di users. Kategori, status tanam, dan role disimpan sebagai string dengan cast ke PHP enum.
2. Relasi: posts dan announcements ke users, commodities ke study_programs. Jika induknya dihapus, kolom relasinya menjadi null.
3. Slug dibuat otomatis dari nama atau judul saat data ditambah. Jika sudah dipakai, beri akhiran angka. Slug tidak berubah saat judul diubah.
4. Berkas gambar lama dihapus saat gambar diganti atau datanya dihapus.
5. Seeder memakai data di database/data/. Email dan password akun awal dibaca dari .env, dan seeder berhenti dengan pesan jelas jika password belum diisi.
```

## Prompt 2: halaman publik memakai database

```text
Ganti App\Support\SampleData dengan model Eloquent di semua controller publik, lalu hapus kelas itu. Aturan tampil mengikuti PRD bagian 3: draf dan berita bertanggal terbit di masa depan menghasilkan 404, pengumuman yang berakhir hanya terbuka lewat tautan langsung.

Pencarian komoditas memakai whereLike pada nama, nama latin, dan varietas. Relasi dimuat dengan with(). Tampilan tidak berubah.
```

## Prompt 3: login dan hak akses

```text
Buat login di /login dan logout sesuai PRD bagian 5 (A-01) dan 6, tanpa paket tambahan:

1. Login dengan email dan password, maksimal 5 percobaan gagal per menit. Pesan gagal tidak memberi tahu apakah email terdaftar.
2. Pengunjung yang membuka /admin diarahkan ke /login.
3. Middleware role memeriksa hak akses di server. Editor hanya boleh membuka dasbor, berita, pengumuman, dan komoditas. Modul lain menghasilkan 403.
4. Tidak ada pendaftaran akun dan reset password.
```

## Prompt 4: halaman admin

```text
Buat halaman admin A-02 sampai A-09 sesuai PRD bagian 5. Ikuti design/admin-*.html dan design/mobile-admin-*.html.

1. Layout admin: menu samping sesuai role, nama dan role pengguna, tombol keluar, dan menu mobile.
2. CRUD berita, pengumuman, komoditas, program studi, fasilitas, dan pengguna. Pengaturan situs satu formulir.
3. Daftar 10 baris per halaman. Daftar komoditas punya pencarian. Di layar kecil, baris tabel menjadi kartu.
4. Validasi di Form Request sesuai PRD bagian 4.3, dengan pesan berbahasa Indonesia di bawah isian yang salah.
5. Hapus selalu meminta konfirmasi. Setelah menyimpan atau menghapus, muncul pesan berhasil.
6. Admin tidak dapat menghapus akunnya sendiri atau menurunkan role-nya sendiri.

URL berbahasa Indonesia, contoh: /admin/komoditas/tambah dan /admin/komoditas/1/ubah.
```

## Prompt 5: pengujian

```text
Tulis feature test untuk T-01 sampai T-08 di PRD bagian 9, dengan kode uji di nama fungsinya. Tambahkan pengujian untuk login, batas percobaan login, unggah dan ganti gambar, perlindungan akun admin, dan CRUD modul lain.

Jalankan php artisan test dan vendor/bin/pint. Laporkan hasilnya apa adanya. Jangan mengubah pengujian supaya lolos.

Periksa halaman admin pada lebar 360px dan 1366px, lalu simpan tangkapan layarnya di docs/screenshots/backend/.
```
