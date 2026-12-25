# Diagram sistem

Gambar PNG untuk laporan ada di `docs/diagram/`.

## 1. Arsitektur

Versi lokal sudah berjalan. Versi online memakai kode yang sama dengan isi `.env` yang berbeda, dan baru dipasang pada langkah 14 sampai 16.

```mermaid
flowchart LR
    U[Pengunjung, editor, admin] --> B[Browser]
    B --> L
    subgraph L[Laravel 13]
        R[Route dan middleware] --> C[Controller dan Form Request]
        C --> M[Model Eloquent]
        C --> V[Tampilan Blade, Tailwind, Alpine.js]
    end
    subgraph Lokal
        D1[(MySQL 8.4)]
        F1[Folder storage/app/public]
    end
    subgraph Online[Online: Vercel dan Supabase, belum dipasang]
        D2[(PostgreSQL)]
        F2[Supabase Storage]
    end
    M --> D1
    M --> F1
    M -.-> D2
    M -.-> F2
```

## 2. Tabel dan relasi

```mermaid
erDiagram
    users |o--o{ posts : menulis
    users |o--o{ announcements : membuat
    study_programs |o--o{ commodities : mengelola
    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin atau editor"
    }
    posts {
        bigint id PK
        bigint user_id FK "boleh kosong"
        string title
        string slug UK
        string excerpt
        text body
        string image_path
        boolean is_published
        datetime published_at
    }
    announcements {
        bigint id PK
        bigint user_id FK "boleh kosong"
        string title
        string slug UK
        text body
        boolean is_published
        datetime published_at
        datetime expires_at
    }
    study_programs {
        bigint id PK
        string name
        string slug UK
        string level
        string accreditation
        string head_name
        text description
    }
    commodities {
        bigint id PK
        bigint study_program_id FK "boleh kosong"
        string name
        string slug UK
        string latin_name
        string variety
        string category
        string garden_block
        decimal area_m2
        string planting_season
        date planted_at
        date harvest_estimate_at
        string growth_status
        text description
        string image_path
        boolean is_published
    }
    facilities {
        bigint id PK
        string name
        text description
        string image_path
        int sort_order
    }
    settings {
        bigint id PK
        string key UK
        text value
    }
```

Jika pengguna atau prodi dihapus, kolom relasinya menjadi kosong dan kontennya tetap ada.

## 3. Pemeriksaan hak akses

```mermaid
flowchart TD
    A[Buka alamat /admin] --> B{Sudah login?}
    B -- Belum --> C[Diarahkan ke /login]
    B -- Sudah --> D{Role boleh membuka modul ini?}
    D -- Tidak --> E[Halaman 403]
    D -- Ya --> F[Halaman terbuka]
    F --> G{Data formulir valid?}
    G -- Tidak --> H[Kembali ke formulir dengan pesan kesalahan]
    G -- Ya --> I[Data disimpan dan pesan berhasil tampil]
```

Pemeriksaan login memakai middleware `auth`. Pemeriksaan role memakai `app/Http/Middleware/EnsureUserHasRole.php`.
