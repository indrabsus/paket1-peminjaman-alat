# SIPALAT — Sistem Informasi Peminjaman Alat

Aplikasi peminjaman alat berbasis web dengan tiga level pengguna.
Dibuat untuk **Uji Kompetensi Keahlian RPL 2025/2026 — Paket 1**
(Kode Soal KM25.4.1.1).

Ditulis dengan **PHP OOP murni** tanpa framework: pola *front controller* +
MVC, `mysqli` dengan *prepared statement*, dan Bootstrap 5 untuk antarmuka.

---

## Fitur

| Fitur | Admin | Petugas | Peminjam |
|-------|:-----:|:-------:|:--------:|
| Login / Logout | ✔ | ✔ | ✔ |
| CRUD user | ✔ | | |
| CRUD alat | ✔ | | |
| CRUD kategori | ✔ | | |
| CRUD data peminjaman | ✔ | | |
| CRUD pengembalian | ✔ | | |
| Log aktifitas | ✔ | | |
| Menyetujui peminjaman | ✔ | ✔ | |
| Memantau pengembalian | ✔ | ✔ | |
| Mencetak laporan | ✔ | ✔ | |
| Melihat daftar alat | ✔ | ✔ | ✔ |
| Mengajukan peminjaman | ✔ | | ✔ |
| Mengembalikan alat | ✔ | ✔ | ✔ |

---

## Kebutuhan Sistem

| Komponen | Versi minimal |
|----------|---------------|
| PHP | 8.0 (diuji pada 8.3) |
| MySQL / MariaDB | 5.7 / 10.4 |
| Ekstensi PHP | `mysqli` (wajib), `mbstring` (opsional) |
| Peramban | Chrome, Firefox, atau Edge versi terbaru |

Koneksi internet dibutuhkan untuk memuat Bootstrap dan FontAwesome dari CDN.

---

## Instalasi

### 1. Salin berkas proyek

Letakkan folder proyek di direktori web server:

| Server | Lokasi |
|--------|--------|
| XAMPP | `C:\xampp\htdocs\peminjaman-alat` |
| Laragon | `C:\laragon\www\peminjaman-alat` |

### 2. Impor basis data

**Lewat phpMyAdmin**

1. Buka `http://localhost/phpmyadmin`
2. Klik tab **Import**
3. Pilih berkas `database/peminjaman_alat.sql`
4. Klik **Go**

Skrip sudah memuat `CREATE DATABASE`, jadi tidak perlu membuat basis data terlebih dahulu.

**Lewat baris perintah**

```bash
mysql -u root -p < database/peminjaman_alat.sql
```

### 3. Sesuaikan konfigurasi

Bawaan aplikasi sudah cocok dengan XAMPP dan Laragon (user `root` tanpa
password). Bila MySQL Anda seperti itu, **lewati langkah ini**.

Bila MySQL Anda memakai password atau port lain, jangan mengubah
`config/config.php`. Salin berkas contoh lalu sesuaikan salinannya:

```bash
copy config\config.local.contoh.php config\config.local.php
```

Isi hanya nilai yang memang berbeda:

```php
define('DB_PASS', 'passwordAndaDiSini');
```

`config/config.local.php` diabaikan oleh Git, sehingga password komputer
Anda tidak akan ikut terunggah saat proyek ini di-*push* atau dibagikan.

### 4. Jalankan aplikasi

Buka `http://localhost/peminjaman-alat` di peramban.

Untuk pengujian cepat tanpa web server, gunakan server bawaan PHP:

```bash
php -S localhost:8000
```

---

## Akun Demo

| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |
| Petugas | `petugas` | `petugas123` |
| Peminjam | `peminjam` | `peminjam123` |
| Peminjam | `rudi` | `peminjam123` |

> Ganti seluruh password bawaan sebelum aplikasi dipakai di lingkungan nyata.

---

## Struktur Proyek

```
paket 1 - peminjaman alat/
├── index.php                  Front controller + tabel rute
├── config/
│   ├── config.php             Konstanta aplikasi & kredensial basis data
│   └── koneksi.php            Titik masuk koneksi
├── Core/
│   ├── Database.php           Singleton MySQLi, prepared statement, transaksi
│   ├── Model.php              Kelas induk model (CRUD generik)
│   ├── Controller.php         Kelas induk controller (view, redirect, hak akses)
│   ├── Auth.php               Sesi, identitas pengguna, token CSRF
│   ├── Flash.php              Pesan sekali tampil
│   └── Helper.php             Fungsi pembantu tampilan
├── Controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── UserController.php
│   ├── KategoriController.php
│   ├── AlatController.php
│   ├── PeminjamanController.php
│   ├── PengembalianController.php
│   ├── LaporanController.php
│   └── LogController.php
├── Models/
│   ├── UserModel.php
│   ├── KategoriModel.php
│   ├── AlatModel.php
│   ├── PeminjamanModel.php
│   ├── PengembalianModel.php
│   └── LogModel.php
├── components/                header, menu, footer, paginasi
├── page/                      Berkas tampilan per modul
├── assets/                    CSS dan JavaScript
├── database/
│   └── peminjaman_alat.sql    Skema lengkap + seed data
└── docs/
    ├── 01-ERD.md
    ├── 02-DESKRIPSI-PROGRAM.md
    ├── 03-DOKUMENTASI-FUNGSI.md
    ├── 04-PENGUJIAN.md
    └── 05-LAPORAN-EVALUASI.md
```

---

## Cara Kerja Routing

Seluruh permintaan masuk lewat `index.php` dan disalurkan berdasarkan
parameter `page` dan `aksi`:

```
index.php?page=<modul>&aksi=<aksi>&id=<id>
```

Contoh:

| URL | Tujuan |
|-----|--------|
| `index.php?page=dashboard` | Dashboard sesuai role |
| `index.php?page=alat` | Daftar alat |
| `index.php?page=alat&aksi=ubah&id=3` | Form ubah alat |
| `index.php?page=peminjaman&aksi=ajukan` | Form pengajuan peminjaman |
| `index.php?page=laporan&aksi=cetak&dari=…&sampai=…` | Laporan siap cetak |

Tabel rute didefinisikan di bagian `$rute` pada `index.php`. Aksi yang tidak
terdaftar menghasilkan halaman 404.

---

## Objek Basis Data

Selain tabel, skrip SQL memuat:

**View** — `v_alat_lengkap`, `v_peminjaman_lengkap`

**Function** — `fn_tarif_denda()`, `fn_hitung_denda()`,
`fn_hitung_terlambat()`, `fn_generate_kode_peminjaman()`

**Stored Procedure** — `sp_ajukan_peminjaman`, `sp_setujui_peminjaman`,
`sp_proses_pengembalian`, `sp_laporan_peminjaman`, `sp_statistik_dashboard`

**Trigger** — `trg_alat_before_insert`, `trg_alat_before_update`,
`trg_detail_after_insert`, `trg_detail_after_delete`,
`trg_peminjaman_after_update`, `trg_user_after_insert`

Pengelolaan stok dipusatkan di trigger sehingga tetap konsisten dari jalur
manapun data diubah — termasuk lewat query manual.

---

## Aturan Bisnis

| Aturan | Nilai | Diatur di |
|--------|-------|-----------|
| Lama peminjaman standar | 7 hari | `MAKS_HARI_PINJAM` di `config.php` |
| Denda keterlambatan | Rp 5.000 / hari | Tabel `pengaturan`, kunci `denda_per_hari` |
| Baris per halaman | 10 (log: 20) | `ITEM_PER_HALAMAN` di `config.php` |

Tarif denda dibaca dari basis data, jadi dapat diubah tanpa menyentuh kode:

```sql
UPDATE pengaturan SET nilai = '10000' WHERE kunci = 'denda_per_hari';
```

---

## Keamanan

- **SQL Injection** — seluruh query memakai *prepared statement*; nama kolom
  dinamis divalidasi dengan regex
- **XSS** — semua output dicetak lewat `e()` (`htmlspecialchars`)
- **CSRF** — token acak diverifikasi dengan `hash_equals()` pada setiap POST
- **Session fixation** — `session_regenerate_id(true)` setelah login berhasil
- **Password** — hash bcrypt lewat `password_hash()`, rehash otomatis
- **Hak akses** — diperiksa di konstruktor controller, ditambah pemeriksaan
  kepemilikan data agar peminjam tidak dapat membuka transaksi milik orang lain

---

## Sebelum Digunakan di Lingkungan Nyata

1. Set `APP_DEBUG` menjadi `false` di `config/config.php`
2. Ganti seluruh password akun demo
3. Buat user MySQL khusus aplikasi (jangan memakai `root`)
4. Aktifkan HTTPS dan set `session.cookie_secure = 1`
5. Pindahkan folder `config/` ke luar *document root*, atau lindungi dengan `.htaccess`
6. Tambahkan pembatasan percobaan login (lihat [`docs/05-LAPORAN-EVALUASI.md`](docs/05-LAPORAN-EVALUASI.md) §3.4)

---

## Dokumentasi

| Berkas | Isi |
|--------|-----|
| [`docs/01-ERD.md`](docs/01-ERD.md) | ERD, normalisasi, indeks, siklus stok |
| [`docs/02-DESKRIPSI-PROGRAM.md`](docs/02-DESKRIPSI-PROGRAM.md) | Analisis kebutuhan, arsitektur, flowchart, pseudocode |
| [`docs/03-DOKUMENTASI-FUNGSI.md`](docs/03-DOKUMENTASI-FUNGSI.md) | Input/proses/output setiap fungsi, prosedur, dan method |
| [`docs/04-PENGUJIAN.md`](docs/04-PENGUJIAN.md) | Skenario uji beserta hasilnya |
| [`docs/05-LAPORAN-EVALUASI.md`](docs/05-LAPORAN-EVALUASI.md) | Fitur berjalan, bug tersisa, rencana pengembangan |
