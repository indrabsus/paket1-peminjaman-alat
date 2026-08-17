# Entity Relationship Diagram (ERD)

Aplikasi Peminjaman Alat — UKK RPL 2025/2026 Paket 1

---

## 1. Diagram Relasi

```mermaid
erDiagram
    USER ||--o{ PEMINJAMAN : "mengajukan"
    USER ||--o{ PEMINJAMAN : "menyetujui (petugas)"
    USER ||--o{ PENGEMBALIAN : "memproses (petugas)"
    USER ||--o{ LOG_AKTIFITAS : "melakukan"

    KATEGORI ||--o{ ALAT : "mengelompokkan"

    PEMINJAMAN ||--|{ DETAIL_PEMINJAMAN : "memiliki"
    ALAT       ||--o{ DETAIL_PEMINJAMAN : "dipinjam pada"

    PEMINJAMAN ||--o| PENGEMBALIAN : "ditutup oleh"

    USER {
        int      id PK
        varchar  username UK
        varchar  password
        varchar  nama
        varchar  email
        varchar  no_hp
        text     alamat
        enum     role "admin|petugas|peminjam"
        enum     status "aktif|nonaktif"
        datetime created_at
    }

    KATEGORI {
        int     id PK
        varchar kode_kategori UK
        varchar nama_kategori
        text    keterangan
    }

    ALAT {
        int     id PK
        varchar kode_alat UK
        varchar nama_alat
        int     id_kategori FK
        varchar merk
        text    spesifikasi
        enum    kondisi "baik|rusak_ringan|rusak_berat"
        int     stok
        int     stok_tersedia
        varchar lokasi
    }

    PEMINJAMAN {
        int      id PK
        varchar  kode_peminjaman UK
        int      id_user FK
        int      id_petugas FK
        date     tgl_pinjam
        date     tgl_harus_kembali
        datetime tgl_approve
        text     keperluan
        text     catatan
        enum     status "diajukan|disetujui|ditolak|selesai"
    }

    DETAIL_PEMINJAMAN {
        int id PK
        int id_peminjaman FK
        int id_alat FK
        int jumlah
        int jumlah_kembali
    }

    PENGEMBALIAN {
        int     id PK
        int     id_peminjaman FK,UK
        int     id_petugas FK
        date    tgl_kembali
        int     terlambat_hari
        decimal denda
        enum    kondisi_alat "baik|rusak_ringan|rusak_berat|hilang"
        text    catatan
    }

    LOG_AKTIFITAS {
        int      id PK
        int      id_user FK
        varchar  modul
        varchar  aksi
        text     keterangan
        varchar  ip_address
        datetime waktu
    }
```

---

## 2. Penjelasan Relasi

| No | Relasi | Kardinalitas | Penjelasan |
|----|--------|--------------|------------|
| 1 | `kategori` → `alat` | 1 : N | Satu kategori memuat banyak alat. `ON DELETE RESTRICT` menahan penghapusan kategori yang masih berisi alat. |
| 2 | `user` → `peminjaman` (`id_user`) | 1 : N | Satu peminjam dapat mengajukan banyak peminjaman. |
| 3 | `user` → `peminjaman` (`id_petugas`) | 1 : N | Satu petugas dapat menyetujui banyak peminjaman. `ON DELETE SET NULL` agar riwayat tetap utuh bila akun petugas dihapus. |
| 4 | `peminjaman` → `detail_peminjaman` | 1 : N | Satu peminjaman dapat memuat beberapa jenis alat. `ON DELETE CASCADE`. |
| 5 | `alat` → `detail_peminjaman` | 1 : N | Satu alat dapat muncul pada banyak transaksi. `ON DELETE RESTRICT` melindungi riwayat. |
| 6 | `peminjaman` → `pengembalian` | 1 : 0..1 | Satu peminjaman menghasilkan paling banyak satu pengembalian (dijaga `UNIQUE` pada `id_peminjaman`). |
| 7 | `user` → `log_aktifitas` | 1 : N | Setiap aksi pengguna tercatat sebagai satu baris log. |

Relasi many-to-many antara **alat** dan **peminjaman** dipecah menjadi tabel penghubung `detail_peminjaman` sehingga satu pengajuan dapat memuat beberapa jenis alat sekaligus dengan jumlah masing-masing.

---

## 3. Normalisasi

Rancangan berada pada **Third Normal Form (3NF)**:

| Bentuk | Pemenuhan |
|--------|-----------|
| **1NF** | Seluruh kolom bernilai atomik. Daftar alat pada satu peminjaman tidak disimpan sebagai teks berulang, melainkan dipecah ke `detail_peminjaman`. |
| **2NF** | Tidak ada ketergantungan parsial. Setiap tabel memakai primary key tunggal (`id`) dan seluruh atribut bergantung penuh padanya. |
| **3NF** | Tidak ada ketergantungan transitif. Nama kategori disimpan sekali di `kategori`, bukan diulang di `alat`. Nama peminjam disimpan di `user`, bukan disalin ke `peminjaman`. |

**Pengecualian yang disengaja** — kolom `terlambat_hari` dan `denda` pada `pengembalian` sebenarnya bisa dihitung ulang dari tanggal. Keduanya tetap disimpan karena tarif denda dapat berubah sewaktu-waktu lewat tabel `pengaturan`; menyimpan hasil perhitungan menjaga nilai historis transaksi tetap akurat.

---

## 4. Indeks

| Tabel | Indeks | Alasan |
|-------|--------|--------|
| `user` | `uq_user_username` (UNIQUE) | Menjamin username tidak ganda dan mempercepat proses login. |
| `user` | `idx_user_role`, `idx_user_status` | Filter daftar user berdasarkan role/status. |
| `alat` | `uq_alat_kode` (UNIQUE) | Kode alat bersifat unik. |
| `alat` | `idx_alat_kategori`, `idx_alat_nama` | Mempercepat filter kategori dan pencarian nama. |
| `peminjaman` | `idx_peminjaman_status` | Halaman persetujuan menyaring `status = 'diajukan'`. |
| `peminjaman` | `idx_peminjaman_user`, `idx_peminjaman_tgl` | Riwayat per peminjam dan laporan per periode. |
| `detail_peminjaman` | `idx_detail_peminjaman`, `idx_detail_alat` | Mempercepat JOIN saat menampilkan rincian. |
| `log_aktifitas` | `idx_log_waktu`, `idx_log_modul` | Pengurutan dan penyaringan log. |

---

## 5. Objek Basis Data Tambahan

### View

| Nama | Kegunaan |
|------|----------|
| `v_alat_lengkap` | Menggabungkan `alat` dengan `kategori` agar query daftar alat cukup satu SELECT. |
| `v_peminjaman_lengkap` | Menggabungkan `peminjaman`, `user` (peminjam & petugas), dan `pengembalian`. Dipakai hampir seluruh halaman transaksi dan laporan. |

### Function

| Nama | Keluaran | Kegunaan |
|------|----------|----------|
| `fn_tarif_denda()` | `DECIMAL(12,2)` | Membaca tarif denda per hari dari tabel `pengaturan`. |
| `fn_hitung_denda(jatuh_tempo, tgl_kembali)` | `DECIMAL(12,2)` | Menghitung nominal denda; selisih hari negatif dianggap 0. |
| `fn_hitung_terlambat(jatuh_tempo, tgl_kembali)` | `INT` | Menghitung jumlah hari keterlambatan. |
| `fn_generate_kode_peminjaman()` | `VARCHAR(25)` | Membuat kode `PJM-YYYYMMDD-NNNN`. |

### Stored Procedure

| Nama | Kegunaan |
|------|----------|
| `sp_ajukan_peminjaman` | Validasi stok, insert header + detail dalam satu transaksi. |
| `sp_setujui_peminjaman` | Mengubah status menjadi disetujui/ditolak beserta pencatatan log. |
| `sp_proses_pengembalian` | Menghitung denda, menyimpan pengembalian, menutup peminjaman. |
| `sp_laporan_peminjaman` | Mengambil data laporan berdasarkan periode dan status. |
| `sp_statistik_dashboard` | Angka ringkas untuk dashboard. |

### Trigger

| Nama | Waktu | Kegunaan |
|------|-------|----------|
| `trg_alat_before_insert` | BEFORE INSERT | Menyamakan `stok_tersedia` dengan `stok` saat alat baru dibuat. |
| `trg_alat_before_update` | BEFORE UPDATE | Menolak (`SIGNAL`) stok tersedia yang negatif atau melebihi stok fisik. |
| `trg_detail_after_insert` | AFTER INSERT | Mengurangi stok tersedia saat alat diajukan. |
| `trg_detail_after_delete` | AFTER DELETE | Mengembalikan stok saat detail dihapus. |
| `trg_peminjaman_after_update` | AFTER UPDATE | Mengembalikan stok saat status berubah menjadi `ditolak` atau `selesai`. |
| `trg_user_after_insert` | AFTER INSERT | Mencatat pembuatan user baru ke log aktifitas. |

---

## 6. Siklus Hidup Stok Alat

Stok adalah bagian paling rawan dari aplikasi ini, sehingga pengelolaannya dipusatkan di **trigger** — bukan tersebar di kode PHP. Dengan begitu stok tetap konsisten dari jalur manapun data diubah.

```mermaid
stateDiagram-v2
    [*] --> Tersedia : alat ditambahkan<br/>(trg_alat_before_insert)

    Tersedia --> Dipesan : pengajuan dibuat<br/>(trg_detail_after_insert : stok_tersedia -= jumlah)

    Dipesan --> Tersedia : ditolak / dibatalkan<br/>(trg_peminjaman_after_update : stok dikembalikan)
    Dipesan --> Dipinjam : disetujui petugas<br/>(stok tetap tertahan)

    Dipinjam --> Tersedia : dikembalikan<br/>(trg_peminjaman_after_update : stok dikembalikan)
```

Alat "dikunci" sejak **pengajuan**, bukan sejak persetujuan. Pilihan ini mencegah *double booking*: dua peminjam tidak dapat mengajukan unit terakhir yang sama sambil menunggu persetujuan petugas.
