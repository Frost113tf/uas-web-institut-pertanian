# Prompt MCP Stitch di Antigravity

Dipakai untuk membuktikan sambungan MCP dan mengekspor desain ke `design/`. API key disimpan di plugin Stitch Design pada Antigravity, di luar repositori ini.

## Prompt 1: daftar proyek

```text
Pakai MCP Stitch. Tampilkan daftar semua proyek Stitch saya: nama dan ID proyek. Jangan mengubah berkas apa pun.
```

## Prompt 2: ekspor desain

```text
Pakai MCP Stitch untuk mengekspor proyek "Portal Kampus Pertanian Meratus" (ID 7754461421125634226) ke folder C:\Praktikum Kuliah\Praktikum Desainweb\UAS Desain Web\design\ (buat foldernya jika belum ada).

1. Ambil daftar semua layar. Lewati layar gaya atau design system.
2. Untuk setiap layar, simpan kode HTML aslinya apa adanya sebagai design/<nama-layar>.html. Nama layar huruf kecil dengan tanda hubung, contoh: beranda.html, katalog-komoditas.html, detail-komoditas.html. Layar mobile diberi awalan mobile-, contoh: mobile-beranda.html.
3. Buat design/README.md berisi tabel: nama berkas, judul layar di Stitch, ID layar, dan ukuran (desktop atau mobile).

Batasan: hanya membuat berkas di dalam folder design itu. Jangan mengubah proyek di Stitch, jangan mengubah berkas lain, jangan menulis API key di berkas mana pun, dan jangan membuat commit.
```

Catatan: folder `design/` berada di luar sandbox Antigravity, jadi penulisan ke sana disetujui satu kali secara manual.

## Prompt 3: foto desain

```text
Pakai MCP Stitch. Ambil semua 25 foto JPG di folder images/ pada proyek ID 7754461421125634226 dan simpan dengan nama aslinya di subfolder images di dalam folder scratch milik percakapan ini. Jangan menjalankan perintah di luar sandbox, jangan menulis ke folder lain, jangan mengubah proyek di Stitch, dan jangan menampilkan atau menyimpan API key. Setelah selesai, sebutkan lokasi folder lengkap dan jumlah berkasnya. Jika MCP tidak bisa memberikan isi foto, berhenti dan jelaskan.
```

Antigravity menyimpan 25 foto. Claude Code lalu mengecilkannya. Foto utama dan foto rektor ada di `public/images/`, sedangkan foto berita, fasilitas, dan komoditas ada di `database/data/images/` untuk diunggah oleh seeder. Bagian foto yang memuat nama kampus atau lembaga lain dipotong. Foto hero dan perpustakaan asli tidak dipakai karena alasan yang sama.
