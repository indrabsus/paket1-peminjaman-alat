# Deskripsi Program

Aplikasi Peminjaman Alat — UKK RPL 2025/2026 Paket 1

---

## 1. Analisis Kebutuhan

### 1.1 Kebutuhan Fungsional

Sesuai tabel fitur pada dokumen soal:

| Fitur | Admin | Petugas | Peminjam | Implementasi |
|-------|:-----:|:-------:|:--------:|--------------|
| Login | ✔ | ✔ | ✔ | `AuthController::prosesLogin()` |
| Logout | ✔ | ✔ | ✔ | `AuthController::logout()` |
| CRUD user | ✔ | | | `UserController` |
| CRUD alat | ✔ | | | `AlatController` |
| CRUD kategori | ✔ | | | `KategoriController` |
| CRUD data peminjaman | ✔ | | | `PeminjamanController` |
| CRUD pengembalian | ✔ | | | `PengembalianController` |
| Log aktifitas | ✔ | | | `LogController` |
| Menyetujui peminjaman | | ✔ | | `PeminjamanController::setujui()` |
| Memantau pengembalian | | ✔ | | `PengembalianController::proses()` |
| Mencetak laporan | | ✔ | | `LaporanController::cetak()` |
| Melihat daftar alat | | | ✔ | `AlatController::index()` |
| Mengajukan peminjaman | | | ✔ | `PeminjamanController::ajukan()` |
| Mengembalikan alat | | | ✔ | `PengembalianController::form()` |

Admin memperoleh akses ke fitur petugas karena perannya sebagai *superuser*; peminjam tidak pernah memperoleh akses lintas peran.

### 1.2 Kebutuhan Non-Fungsional

| Aspek | Ketentuan |
|-------|-----------|
| **Keamanan** | Seluruh query memakai *prepared statement*; password di-hash bcrypt; setiap form POST diproteksi token CSRF; sesi diperbarui (`session_regenerate_id`) setelah login. |
| **Kinerja** | Daftar data dibatasi `LIMIT`/`OFFSET` (10 baris per halaman, 20 untuk log); JOIN yang berulang dibungkus dalam VIEW; kolom yang sering difilter diberi indeks. |
| **Integritas** | Perubahan stok dipusatkan di TRIGGER; operasi multi-tabel dibungkus transaksi dengan COMMIT/ROLLBACK; *foreign key* menahan penghapusan data yang masih dirujuk. |
| **Kompatibilitas** | PHP 8.0+ dan MySQL 5.7+ / MariaDB 10.4+; antarmuka responsif dengan Bootstrap 5. |

### 1.3 Aturan Bisnis

1. Lama peminjaman standar **7 hari** (`MAKS_HARI_PINJAM`).
2. Denda keterlambatan **Rp 5.000 per hari**, dibaca dari tabel `pengaturan` sehingga dapat diubah tanpa menyentuh kode.
3. Alat "dikunci" sejak **pengajuan**, bukan sejak persetujuan, untuk mencegah *double booking*.
4. Hanya peminjaman berstatus `disetujui` yang dapat diproses pengembaliannya.
5. Peminjam dapat membatalkan pengajuan **selama** statusnya masih `diajukan`.
6. Admin tidak dapat menghapus, menonaktifkan, atau menurunkan role akun miliknya sendiri.

---

## 2. Metode Pengembangan

Pengembangan mengikuti model **Waterfall sederhana**:

```mermaid
flowchart LR
    A["1. Analisis<br/>Kebutuhan"] --> B["2. Desain<br/>ERD & Arsitektur"]
    B --> C["3. Implementasi<br/>Kode Program"]
    C --> D["4. Pengujian<br/>Test Case"]
    D --> E["5. Dokumentasi<br/>& Evaluasi"]
    D -.perbaikan bug.-> C
```

| Tahap | Keluaran | Berkas |
|-------|----------|--------|
| 1. Analisis Kebutuhan | Tabel fitur, aturan bisnis | Dokumen ini, bagian 1 |
| 2. Desain | ERD, diagram alur, rancangan arsitektur | `01-ERD.md`, dokumen ini bagian 3–4 |
| 3. Implementasi | Kode program dan skema basis data | `Controllers/`, `Models/`, `database/` |
| 4. Pengujian | 10 skenario uji beserta hasilnya | `04-PENGUJIAN.md` |
| 5. Dokumentasi | Dokumentasi modul dan laporan evaluasi | `03-DOKUMENTASI-FUNGSI.md`, `05-LAPORAN-EVALUASI.md` |

---

## 3. Arsitektur Aplikasi

### 3.1 Pola Front Controller + MVC

Seluruh permintaan masuk melalui satu berkas `index.php`, lalu disalurkan ke controller berdasarkan parameter `?page=` dan `&aksi=`.

```mermaid
flowchart TD
    A["Browser<br/>index.php?page=alat&aksi=ubah&id=3"] --> B["index.php<br/>(Front Controller)"]
    B --> C{"Tabel rute<br/>page + aksi valid?"}
    C -- tidak --> D["Halaman 404"]
    C -- ya --> E["Controller<br/>AlatController::ubah()"]
    E --> F{"Cek hak akses<br/>wajibRole()"}
    F -- ditolak --> G["Halaman 403"]
    F -- diizinkan --> H["Model<br/>AlatModel::find()"]
    H --> I["Database<br/>prepared statement"]
    I --> H
    H --> E
    E --> J["View<br/>page/alat/form.php"]
    J --> K["header + menu + konten + footer"]
    K --> A
```

### 3.2 Struktur Folder

```
paket 1 - peminjaman alat/
├── index.php                  Front controller + tabel rute
├── config/
│   ├── config.php             Konstanta aplikasi & kredensial basis data
│   └── koneksi.php            Titik masuk koneksi
├── Core/                      Kelas inti (kerangka kerja mini)
│   ├── Database.php           Singleton MySQLi + prepared statement + transaksi
│   ├── Model.php              Kelas induk model (CRUD generik)
│   ├── Controller.php         Kelas induk controller (view, redirect, hak akses)
│   ├── Auth.php               Sesi, identitas pengguna, CSRF
│   ├── Flash.php              Pesan sekali tampil
│   └── Helper.php             Fungsi pembantu tampilan
├── Controllers/               Pengendali per modul
├── Models/                    Akses data per tabel
├── components/                header, menu, footer, paginasi
├── page/                      Berkas tampilan
├── assets/                    CSS dan JavaScript
├── database/
│   └── peminjaman_alat.sql    Skema + view + function + trigger + procedure + seed
└── docs/                      Dokumentasi
```

### 3.3 Pembagian Tanggung Jawab

| Lapisan | Tanggung jawab | Yang **tidak** dilakukan |
|---------|----------------|--------------------------|
| **View** (`page/`) | Menampilkan data, meng-escape output dengan `e()` | Tidak pernah mengakses basis data langsung |
| **Controller** | Validasi input, cek hak akses, memilih view | Tidak menulis SQL |
| **Model** | Menyusun query, memanggil procedure, transaksi | Tidak mencetak HTML |
| **Database** (`Core/Database.php`) | Prepared statement, COMMIT/ROLLBACK | Tidak mengetahui aturan bisnis |
| **Basis data** (trigger/function) | Konsistensi stok, perhitungan denda | — |

---

## 4. Diagram Alur Proses Utama

### 4.1 Proses Login

**Input** : `username`, `password`
**Output** : sesi aktif dan pengalihan ke dashboard, atau pesan kesalahan

```mermaid
flowchart TD
    A([Mulai]) --> B[/"Input username & password"/]
    B --> C{"Token CSRF valid?"}
    C -- tidak --> Z1["Pesan: token tidak valid"] --> B
    C -- ya --> D{"Kedua field terisi?"}
    D -- tidak --> Z2["Pesan: wajib diisi"] --> B
    D -- ya --> E["SELECT user<br/>WHERE username = ?<br/>AND status = 'aktif'"]
    E --> F{"User ditemukan?"}
    F -- tidak --> G["Catat log 'login_gagal'"]
    F -- ya --> H{"password_verify<br/>cocok?"}
    H -- tidak --> G
    G --> Z3["Pesan: username atau<br/>password salah"] --> B
    H -- ya --> I["session_regenerate_id(true)"]
    I --> J["Simpan user_id, username,<br/>nama, role ke sesi"]
    J --> K["Catat log 'login'"]
    K --> L["Alihkan ke dashboard<br/>sesuai role"]
    L --> M([Selesai])
```

Pesan kesalahan sengaja dibuat sama untuk kasus "username tidak ada" dan "password salah" agar tidak membocorkan username mana yang benar-benar terdaftar.

**Pseudocode**

```
FUNGSI prosesLogin(username, password)
    JIKA token_csrf TIDAK valid MAKA
        KEMBALIKAN gagal("Token keamanan tidak valid")

    JIKA username kosong ATAU password kosong MAKA
        KEMBALIKAN gagal("Username dan password wajib diisi")

    user ← SELECT * FROM user
             WHERE username = ? AND status = 'aktif'

    JIKA user = NULL ATAU BUKAN password_verify(password, user.password) MAKA
        catatLog('auth', 'login_gagal', username)
        KEMBALIKAN gagal("Username atau password salah")

    regenerasiIdSesi()
    sesi.user_id  ← user.id
    sesi.role     ← user.role
    catatLog('auth', 'login', user.username)

    KEMBALIKAN alihkan('dashboard')
SELESAI
```

---

### 4.2 Proses Peminjaman Alat

**Input** : daftar `(id_alat, jumlah)`, `tgl_pinjam`, `tgl_harus_kembali`, `keperluan`
**Output** : record peminjaman berstatus `diajukan` dan stok tersedia berkurang

```mermaid
flowchart TD
    A([Mulai]) --> B[/"Pilih alat, jumlah,<br/>tanggal, keperluan"/]
    B --> C{"Validasi form<br/>lolos?"}
    C -- tidak --> Z1["Tampilkan daftar kesalahan"] --> B
    C -- ya --> D["BEGIN TRANSACTION"]
    D --> E["INSERT header peminjaman<br/>status = 'diajukan'"]
    E --> F["Ambil item berikutnya"]
    F --> G["SELECT stok_tersedia<br/>FROM alat WHERE id = ?<br/>FOR UPDATE"]
    G --> H{"stok_tersedia<br/>≥ jumlah?"}
    H -- tidak --> I["ROLLBACK"]
    I --> Z2["Pesan: stok tidak mencukupi"] --> B
    H -- ya --> J["INSERT detail_peminjaman"]
    J --> K["TRIGGER trg_detail_after_insert<br/>stok_tersedia -= jumlah"]
    K --> L{"Masih ada<br/>item lain?"}
    L -- ya --> F
    L -- tidak --> M["COMMIT"]
    M --> N["Catat log 'peminjaman/tambah'"]
    N --> O["Tampilkan detail peminjaman"]
    O --> P([Selesai])
```

`SELECT … FOR UPDATE` mengunci baris alat selama transaksi berlangsung. Tanpa penguncian ini, dua pengajuan yang berjalan bersamaan dapat sama-sama membaca stok terakhir dan membuat stok menjadi negatif.

**Pseudocode**

```
FUNGSI ajukanPeminjaman(id_user, items[], tgl_pinjam, tgl_kembali, keperluan)
    JIKA items kosong MAKA
        KEMBALIKAN gagal("Pilih minimal satu alat")

    JIKA tgl_kembali < tgl_pinjam MAKA
        KEMBALIKAN gagal("Tanggal kembali tidak valid")

    MULAI TRANSAKSI
    COBA
        kode ← buatKodePeminjaman()          // PJM-YYYYMMDD-NNNN
        INSERT INTO peminjaman (kode, id_user, tanggal…, status='diajukan')
        id_peminjaman ← id_terakhir()

        UNTUK SETIAP item DALAM items LAKUKAN
            alat ← SELECT stok_tersedia FROM alat
                    WHERE id = item.id_alat FOR UPDATE

            JIKA alat = NULL MAKA
                LEMPAR Kesalahan("Alat tidak ditemukan")

            JIKA alat.stok_tersedia < item.jumlah MAKA
                LEMPAR Kesalahan("Stok tidak mencukupi")

            INSERT INTO detail_peminjaman (id_peminjaman, id_alat, jumlah)
            // TRIGGER otomatis mengurangi stok_tersedia
        SELESAI UNTUK

        COMMIT
        KEMBALIKAN sukses(kode)
    TANGKAP kesalahan
        ROLLBACK
        KEMBALIKAN gagal(kesalahan.pesan)
    SELESAI COBA
SELESAI
```

---

### 4.3 Proses Persetujuan oleh Petugas

```mermaid
flowchart TD
    A([Mulai]) --> B["Petugas membuka<br/>halaman persetujuan"]
    B --> C[/"Pilih keputusan<br/>+ catatan"/]
    C --> D["CALL sp_setujui_peminjaman"]
    D --> E["START TRANSACTION"]
    E --> F["SELECT status<br/>FOR UPDATE"]
    F --> G{"status = 'diajukan'?"}
    G -- tidak --> H["ROLLBACK"] --> Z1["Pesan: sudah diproses"]
    G -- ya --> I{"Keputusan?"}
    I -- setuju --> J["UPDATE status = 'disetujui'<br/>stok tetap tertahan"]
    I -- tolak --> K["UPDATE status = 'ditolak'"]
    K --> L["TRIGGER trg_peminjaman_after_update<br/>stok dikembalikan"]
    J --> M["INSERT log_aktifitas"]
    L --> M
    M --> N["COMMIT"]
    N --> O([Selesai])
```

---

### 4.4 Proses Pengembalian Alat dan Perhitungan Denda

**Input** : `id_peminjaman`, `tgl_kembali`, `kondisi_alat`, `catatan`
**Output** : record pengembalian, nominal denda, stok kembali tersedia

```mermaid
flowchart TD
    A([Mulai]) --> B[/"Input tgl kembali,<br/>kondisi alat, catatan"/]
    B --> C["CALL sp_proses_pengembalian"]
    C --> D["START TRANSACTION"]
    D --> E["SELECT status, tgl_harus_kembali<br/>FROM peminjaman FOR UPDATE"]
    E --> F{"status = 'disetujui'?"}
    F -- tidak --> G["ROLLBACK"] --> Z1["Pesan: tidak dapat<br/>dikembalikan"]
    F -- ya --> H["selisih ← DATEDIFF<br/>(tgl_kembali, tgl_harus_kembali)"]
    H --> I{"selisih > 0?"}
    I -- tidak --> J["terlambat ← 0<br/>denda ← 0"]
    I -- ya --> K["terlambat ← selisih<br/>denda ← selisih × fn_tarif_denda()"]
    J --> L["INSERT INTO pengembalian"]
    K --> L
    L --> M["UPDATE detail_peminjaman<br/>jumlah_kembali = jumlah"]
    M --> N["UPDATE peminjaman<br/>status = 'selesai'"]
    N --> O["TRIGGER trg_peminjaman_after_update<br/>stok_tersedia dikembalikan"]
    O --> P["INSERT log_aktifitas"]
    P --> Q["COMMIT"]
    Q --> R["Tampilkan nominal denda"]
    R --> S([Selesai])
```

**Pseudocode perhitungan denda**

```
FUNGSI fn_hitung_denda(tgl_harus_kembali, tgl_kembali)
    selisih ← DATEDIFF(tgl_kembali, tgl_harus_kembali)

    JIKA selisih ≤ 0 MAKA
        KEMBALIKAN 0                       // tepat waktu atau lebih awal

    tarif ← SELECT nilai FROM pengaturan
             WHERE kunci = 'denda_per_hari'

    KEMBALIKAN selisih × tarif
SELESAI
```

**Contoh perhitungan**

| Jatuh tempo | Tgl kembali | Selisih | Denda |
|-------------|-------------|--------:|------:|
| 2026-08-20 | 2026-08-18 | −2 hari | Rp 0 |
| 2026-08-20 | 2026-08-20 | 0 hari | Rp 0 |
| 2026-08-20 | 2026-08-23 | 3 hari | Rp 15.000 |
| 2026-08-20 | 2026-09-01 | 12 hari | Rp 60.000 |

Perhitungan dilakukan di **basis data**, bukan di PHP. Dengan begitu nominal denda tetap sama meskipun data diakses lewat jalur lain (mis. laporan atau query manual).

---

## 5. Alur Status Peminjaman

```mermaid
stateDiagram-v2
    [*] --> diajukan : peminjam mengajukan

    diajukan --> disetujui : petugas menyetujui
    diajukan --> ditolak   : petugas menolak
    diajukan --> ditolak   : peminjam membatalkan

    disetujui --> selesai  : alat dikembalikan

    ditolak --> [*]
    selesai --> [*]
```

| Status | Arti | Stok tertahan? |
|--------|------|:--------------:|
| `diajukan` | Menunggu keputusan petugas | Ya |
| `disetujui` | Alat sedang dipinjam | Ya |
| `ditolak` | Pengajuan ditolak atau dibatalkan | Tidak |
| `selesai` | Alat sudah dikembalikan | Tidak |

---

## 6. Keamanan

| Ancaman | Penanganan | Lokasi |
|---------|-----------|--------|
| **SQL Injection** | Seluruh query memakai *prepared statement*; nama kolom dinamis divalidasi regex | `Core/Database.php`, `Model::kolomAman()` |
| **XSS** | Semua output dicetak melalui `e()` (`htmlspecialchars`) | Seluruh berkas di `page/` |
| **CSRF** | Token acak 32 byte diverifikasi dengan `hash_equals()` pada setiap POST | `Auth::csrfToken()`, `Controller::wajibCsrf()` |
| **Session fixation** | `session_regenerate_id(true)` setelah login berhasil | `Auth::login()` |
| **Password bocor** | Hash bcrypt via `password_hash()`; rehash otomatis bila algoritma berubah | `UserModel::autentikasi()` |
| **Akses lintas peran** | `wajibRole()` di konstruktor controller + pemeriksaan kepemilikan data | Seluruh controller |
| **Enumerasi username** | Pesan gagal login dibuat seragam | `AuthController::prosesLogin()` |

### Pemeriksaan Kepemilikan Data

Membatasi menu saja tidak cukup — peminjam masih dapat mengetik URL secara manual. Karena itu setiap akses data transaksi diperiksa kepemilikannya:

```php
// PeminjamanController::detail()
if (Auth::isPeminjam() && (int) $peminjaman['id_user'] !== Auth::id()) {
    $this->error403();
}
```

Pada halaman daftar, pembatasan diterapkan langsung di klausa WHERE:

```php
if (Auth::isPeminjam()) {
    $filter['id_user'] = Auth::id();
}
```

---

## 7. Optimasi Kinerja

Sesuai butir 8 dokumen soal:

| Ketentuan | Penerapan |
|-----------|-----------|
| **Query efisien** | JOIN berulang dibungkus VIEW (`v_peminjaman_lengkap`); kolom yang sering difilter diberi indeks; `COUNT(*)` untuk paginasi dijalankan terpisah dari query data. |
| **Hindari looping tidak perlu** | Rekap per bulan dihitung dengan satu query `GROUP BY MONTH(...)`, bukan 12 query terpisah. Statistik dashboard diambil sekali lewat `sp_statistik_dashboard`. |
| **Gunakan LIMIT** | Setiap daftar memakai `LIMIT ? OFFSET ?` (10 baris per halaman; 20 untuk log). Dashboard hanya mengambil 5–8 baris teratas. |

Contoh — rekap bulanan dengan satu query:

```php
// Satu query untuk 12 bulan, bukan 12 query terpisah
$baris = $this->db->fetchAll(
    "SELECT MONTH(`tgl_pinjam`) AS `bulan`, COUNT(*) AS `jumlah`
       FROM `peminjaman`
      WHERE YEAR(`tgl_pinjam`) = ?
      GROUP BY MONTH(`tgl_pinjam`)",
    [$tahun]
);
```
