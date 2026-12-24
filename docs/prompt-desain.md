# Prompt desain Google Stitch

Prompt ini disusun dari `docs/PRD.md`. Kodenya (P-01, A-05, dan seterusnya) merujuk ke PRD.

## Cara pakai

1. Buat proyek baru di Google Stitch untuk tampilan web.
2. Kirim **Prompt 1** lebih dulu, karena prompt itu menetapkan gaya untuk semua halaman.
3. Kirim Prompt 2 sampai 7 satu per satu di proyek yang sama.
4. Lakukan minimal dua revisi, lalu catat di tabel "Catatan revisi".
5. Simpan tangkapan layar semua halaman di `docs/screenshots/stitch/`.

## Arah desain

| Bagian | Keputusan |
|---|---|
| Kesan | Seperti papan informasi di kebun percobaan: jelas, tertata, dan dekat dengan lapangan |
| Hijau daun `#1F4D2B` | Warna utama: header, tombol utama, tautan |
| Kuning padi `#E3B23C` | Aksen: label blok dan penanda. Teks di atasnya selalu gelap |
| Cokelat tanah `#6B4226` | Teks kecil dan garis pada label kebun |
| Latar `#F7F8F2` | Latar halaman. Kartu berwarna putih |
| Teks `#1C2A1E` | Teks utama |
| Huruf judul | Bitter |
| Huruf isi | Source Sans 3 |
| Elemen khas | Label blok kebun (contoh: `A-03`) di sudut kartu komoditas, seperti papan nama petak tanaman |

## Prompt 1: gaya umum dan beranda (P-01)

```text
Rancang website portal kampus bernama "Institut Pertanian Meratus", sebuah institut pertanian di Kalimantan Selatan. Pengunjungnya calon mahasiswa, mahasiswa, petani, dan masyarakat umum. Semua teks antarmuka berbahasa Indonesia.

Gaya untuk semua halaman:
- Kesan: seperti papan informasi di kebun percobaan. Jelas, tertata, dan dekat dengan lapangan. Bukan gaya startup teknologi.
- Warna: hijau daun #1F4D2B sebagai warna utama, kuning padi #E3B23C sebagai aksen dengan teks gelap di atasnya, cokelat tanah #6B4226 untuk teks kecil pada label, latar halaman #F7F8F2, kartu putih, teks utama #1C2A1E.
- Huruf: Bitter untuk judul, Source Sans 3 untuk isi.
- Sudut kartu 6px, garis tepi tipis, tanpa gradasi dan tanpa bayangan tebal.
- Foto: tanaman, lahan, dan kegiatan mahasiswa di kebun dengan cahaya alami.
- Elemen khas: setiap kartu komoditas punya label blok kebun kecil berwarna kuning padi di sudut kiri atas foto, berisi kode seperti "A-03", mirip papan nama petak tanaman.
- Rata kiri untuk judul bagian dan isi teks.

Buat halaman Beranda versi desktop lebar 1366px dengan urutan:
1. Header: nama institut di kiri. Menu: Beranda, Profil, Program Studi, Komoditas, Berita, Pengumuman, Fasilitas.
2. Hero: foto kebun percobaan yang besar, judul "Belajar pertanian langsung dari kebunnya", satu kalimat penjelasan, tombol utama "Lihat komoditas kebun", dan tombol kedua "Lihat program studi".
3. Komoditas kebun percobaan: 4 kartu komoditas berisi foto, label blok, nama, nama latin miring, kategori, dan status tanam. Ada tautan "Lihat semua komoditas".
4. Sambutan rektor: foto di satu sisi, kutipan sambutan singkat di sisi lain, dan tautan "Baca sambutan lengkap".
5. Berita dan pengumuman berdampingan: 3 berita dengan foto di kolom lebar, 3 pengumuman bertanggal di kolom sempit.
6. Program studi: 4 prodi dengan nama, jenjang, dan akreditasi.
7. Fasilitas: 4 foto dengan nama fasilitas.
8. Footer hijau tua: alamat, email, telepon, dan tautan menu.

Contoh komoditas: Padi Ciherang (Oryza sativa, blok A-03, Siap panen), Cabai Rawit (Capsicum frutescens, blok B-01, Masa tumbuh), Karet (Hevea brasiliensis, blok D-02, Masa tumbuh), Jahe Merah (Zingiber officinale, blok C-04, Pembibitan).
```

## Prompt 2: katalog komoditas (P-10)

```text
Dengan gaya yang sama, buat halaman "Katalog Komoditas Kebun Percobaan" versi desktop 1366px.

- Judul halaman, satu kalimat penjelasan, dan jumlah hasil, contoh: "16 komoditas".
- Baris penyaring dalam satu baris: kolom pencarian "Cari nama, nama latin, atau varietas", pilihan Kategori (Tanaman pangan, Hortikultura, Perkebunan, Tanaman obat), pilihan Status tanam (Pembibitan, Masa tumbuh, Siap panen, Selesai panen), tombol "Terapkan", dan tautan "Hapus filter".
- Grid 4 kolom berisi 12 kartu komoditas dengan label blok kebun, foto, nama, nama latin miring, kategori, dan status tanam.
- Status tanam dibedakan dengan teks dan ikon kecil, tidak hanya dengan warna.
- Paginasi di bawah grid.

Buat juga versi saat tidak ada hasil, dengan pesan "Tidak ada komoditas yang cocok" dan tombol "Hapus filter".
```

## Prompt 3: detail komoditas (P-11)

```text
Dengan gaya yang sama, buat halaman detail komoditas "Padi Ciherang" versi desktop 1366px.

- Remah roti: Beranda / Komoditas / Padi Ciherang.
- Foto besar di kiri dengan label blok "A-03".
- Di kanan: nama, nama latin Oryza sativa, status "Siap panen", dan tabel data berisi Varietas, Kategori, Blok kebun, Luas tanam 1.200 m², Musim tanam, Tanggal tanam, Perkiraan panen, dan Prodi pengelola Agroteknologi.
- Di bawahnya: deskripsi dengan lebar baris yang nyaman dibaca.
- Bagian "Komoditas lain di kategori ini" berisi 3 kartu.
```

## Prompt 4: halaman publik lainnya (P-02 sampai P-09)

```text
Dengan gaya, header, dan footer yang sama, buat halaman desktop 1366px berikut:

1. Profil: sambutan rektor lengkap dengan foto, visi, dan daftar misi.
2. Daftar berita: grid 3 kolom berisi foto, tanggal, judul, dan ringkasan, dengan paginasi.
3. Detail berita: judul, tanggal, penulis, foto, dan isi artikel satu kolom.
4. Daftar pengumuman: daftar baris dengan tanggal di kiri, judul dan masa berlaku di kanan, tanpa foto.
5. Detail pengumuman: judul, tanggal, masa berlaku, dan isi.
6. Program studi: daftar prodi berisi nama, jenjang, dan akreditasi.
7. Detail program studi: deskripsi, ketua prodi, dan kartu komoditas yang dikelola prodi.
8. Fasilitas: foto, nama, dan deskripsi.
```

## Prompt 5: login dan dasbor admin (A-01, A-02)

```text
Dengan warna dan huruf yang sama, buat dua halaman untuk pengelola situs, versi desktop 1366px. Tampilannya lebih sederhana dan padat daripada halaman publik.

1. Login: formulir di tengah berisi nama institut, Email, Password, dan tombol "Masuk". Tampilkan contoh pesan salah "Email atau password tidak sesuai". Tidak ada tautan pendaftaran.
2. Dasbor: menu samping berisi Dasbor, Berita, Pengumuman, Komoditas, Program studi, Fasilitas, Pengaturan, dan Pengguna. Bagian atas berisi nama pengguna, role, dan tombol "Keluar". Isi halaman: jumlah berita, pengumuman, dan komoditas, lalu jumlah komoditas per status tanam, serta daftar komoditas yang terakhir diperbarui.
```

## Prompt 6: kelola komoditas (A-05)

```text
Dengan tata letak admin yang sama, buat dua halaman desktop 1366px:

1. Daftar komoditas: tombol "Tambah komoditas", kolom pencarian, dan tabel berisi foto kecil, nama, kategori, blok, status tanam, terbit atau draf, serta aksi Ubah dan Hapus. Ada paginasi dan pesan berhasil "Komoditas disimpan". Tampilkan juga dialog konfirmasi hapus.
2. Formulir komoditas dua kolom: Nama, Nama latin, Varietas, Kategori, Blok kebun, Luas tanam (m²), Musim tanam, Tanggal tanam, Perkiraan panen, Status tanam, Prodi pengelola, Deskripsi, Foto dengan pratinjau, dan pilihan "Terbitkan". Label berada di atas input. Tampilkan contoh pesan kesalahan di bawah satu input. Tombol: "Simpan" dan "Batal".

Halaman admin lain (berita, pengumuman, program studi, fasilitas, pengguna) akan memakai pola tabel dan formulir ini.
```

## Prompt 7: versi mobile

```text
Buat versi mobile lebar 360px untuk halaman Beranda, Katalog Komoditas, Detail Komoditas, Login, dan Daftar Komoditas admin.

- Header berisi nama institut dan tombol menu. Tampilkan juga keadaan menu terbuka.
- Kartu komoditas satu kolom. Penyaring disusun ke bawah.
- Tabel admin berubah menjadi daftar kartu.
- Tidak ada bagian yang harus digeser ke samping. Tombol minimal setinggi 44px dan teks isi minimal 16px.
```

## Contoh prompt revisi

Pilih atau ubah sesuai kekurangan yang benar-benar terlihat pada hasil Stitch.

```text
Pada kartu komoditas, buat label blok kebun lebih mudah dibaca: latar #E3B23C, teks #1C2A1E, dan letaknya sama di semua kartu. Jangan ubah bagian lain.
```

```text
Pada Beranda, kurangi tinggi hero supaya judul bagian "Komoditas kebun percobaan" sudah terlihat di layar 1366x768 tanpa menggulir. Jangan ubah bagian lain.
```

```text
Samakan header, footer, warna, dan ukuran judul di semua halaman publik dengan halaman Beranda.
```

## Catatan revisi

Diisi setelah prompt dijalankan di Stitch. Minimal dua revisi.

| No | Tanggal | Halaman | Masalah yang terlihat | Prompt revisi | Hasil |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
