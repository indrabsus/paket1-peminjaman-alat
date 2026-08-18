# SIPALAT — Kunci Jawaban Pertemuan 6

Branch **`jawaban-alat-p6-read`** — modul **Alat** sampai tahap **menampilkan data**.

| | |
|---|---|
| **Materi** | Pertemuan 6 — Alat, READ (tampil data) |
| **TODO terisi** | 16, 17, 18, 21, 22, 27, 28 |
| **Prasyarat** | Modul Kategori sudah tuntas (`jawaban-p5-delete`) |

## Yang dikerjakan di pertemuan ini

| Berkas | Isi |
|--------|-----|
| `Models/AlatModel.php` | `$table`, `$fillable`, `semuaDenganKategori()` |
| `Controllers/AlatController.php` | konstruktor (dua model) dan `index()` |
| `page/alat/index.php` | baris tabel dan kolom stok berwarna |
| `index.php` | rute `alat` → `index` |
| `components/menu.php` | menu Data Alat |

## Dua hal baru dibanding modul Kategori

**1. Controller memakai dua model.**

`AlatController` memanggil `AlatModel` **dan** `KategoriModel`. Itu wajar —
sebuah controller boleh memanggil model mana pun yang datanya ia butuhkan.
Yang dilarang adalah controller menulis SQL sendiri.

**2. Data diambil dari VIEW, bukan tabel.**

Tabel `alat` hanya menyimpan `id_kategori` berupa angka. Supaya yang tampil
nama kategorinya, dibutuhkan JOIN. Query JOIN itu sudah disiapkan sekali di
basis data sebagai VIEW `v_alat_lengkap`, sehingga model cukup membacanya
seperti tabel biasa:

```php
return $this->db->fetchAll(
    "SELECT * FROM `v_alat_lengkap` ORDER BY `nama_alat` ASC"
);
```

Tanyakan ke siswa: *kenapa tidak menulis JOIN langsung di model?* Jawabannya,
query yang sama akan berulang di banyak tempat. VIEW menulisnya sekali saja.

## Membandingkan

```bash
git diff jawaban-p5-delete jawaban-alat-p6-read
```

## Tahap lainnya

| Branch | Pertemuan |
|--------|-----------|
| `starter-murid` | kerangka TODO 1–30 |
| `jawaban-p2-read` … `jawaban-p5-delete` | 2–5 — modul Kategori |
| **`jawaban-alat-p6-read`** | **6 — Alat, tampil data (branch ini)** |
| `jawaban-alat-p7-create` | 7 — Alat, tambah data |
| `jawaban-alat-p8-update` | 8 — Alat, ubah data |
| `jawaban-alat-p9-delete` | 9 — Alat, hapus data |
| `main` | aplikasi lengkap |

---

## Tentang Proyek Ini

Login, tampilan, paginasi, dan koneksi basis data sudah tersedia sejak awal.
Yang dibangun siswa adalah modul CRUD-nya.

> Aplikasi versi lengkapnya ada di branch **`main`**. Gunakan sebagai kunci
> jawaban:
> ```bash
> git checkout main
> ```

---

## Yang Sudah Tersedia

Bagian berikut tinggal dipakai, tidak perlu dibuat ulang:

| Bagian | Berkas |
|--------|--------|
| Login, logout, profil | `Controllers/AuthController.php`, `Models/UserModel.php` |
| Sesi & hak akses | `Core/Auth.php` |
| CRUD dasar (diwariskan) | `Core/Model.php` |
| Koneksi & prepared statement | `Core/Database.php` |
| Kerangka controller | `Core/Controller.php` |
| Pesan notifikasi | `Core/Flash.php` |
| Fungsi tampilan | `Core/Helper.php` |
| Tampilan | `components/header.php`, `menu.php`, `footer.php` |
| Paginasi | `components/paginasi.php` |
| Struktur basis data | `database/peminjaman_alat.sql` |

Basis datanya **utuh** — seluruh tabel (`kategori`, `alat`, `peminjaman`,
`pengembalian`, dan lainnya) sudah ada beserta datanya. Yang dihapus hanya
kode PHP-nya.

---

## Yang Harus Dibuat Siswa

| Modul | Tingkat kesulitan |
|-------|-------------------|
| **Kategori** | ⭐ Mulai dari sini — tanpa relasi |
| **Alat** | ⭐⭐ Ada dropdown kategori |
| **User** | ⭐⭐ Ada hash password |
| Peminjaman & Pengembalian | ⭐⭐⭐ Ada transaksi — untuk tahap lanjut |

---

## Berkas Kerangka Modul Kategori

Modul Kategori sudah disiapkan berkas kerangkanya. Struktur kelas, nama
method, dan penjelasannya sudah lengkap — yang dikosongkan hanya isi
method, ditandai `TODO`. Siswa mengisi bagian kosong, bukan menulis dari
halaman putih.

| Berkas | TODO | Bagian yang dikerjakan |
|--------|:----:|------------------------|
| `Models/KategoriModel.php` | 1–2 | Nama tabel dan daftar kolom |
| `Models/KategoriModel.php` | 3–4 | *(lanjutan)* `dipakai()`, `kodeBerikutnya()` |
| `Controllers/KategoriController.php` | 5–10 | Konstruktor, tampil, tambah, simpan, ubah, hapus |
| `page/kategori/index.php` | 11–12 | Baris tabel dan tombol aksi |
| `page/kategori/form.php` | 13–15 | Mode form, input tersembunyi, isian |

Kerjakan berurutan sesuai nomornya. Cari dengan menekan `Ctrl+F` lalu
ketik `TODO`.

**Rutenya sengaja belum didaftarkan.** Mendaftarkan rute di `index.php`
adalah langkah 4 yang harus dikerjakan sendiri — itulah bagian yang
mengajarkan cara kerja router.

Bila macet, bandingkan dengan versi jadinya:

```bash
git show main:Controllers/KategoriController.php
```

---

## Langkah Membuat Satu Modul

Kerjakan berurutan. Rute sengaja diletakkan di langkah 4: rakit dulu
semuanya, saklar dinyalakan belakangan.

### 1. Model — `Models/KategoriModel.php`

File pertama yang dibuat. Karena `extends Model`, fungsi `all()`, `find()`,
`create()`, `update()`, dan `delete()` sudah diwarisi secara gratis.

```php
<?php
class KategoriModel extends Model
{
    protected string $table    = 'kategori';
    protected array  $fillable = ['kode_kategori', 'nama_kategori', 'keterangan'];
}
```

### 2. Controller — `Controllers/KategoriController.php`

Mulai dari method `index()` saja.

```php
<?php
class KategoriController extends Controller
{
    private KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->wajibRole(ROLE_ADMIN);         // hanya admin yang boleh
        $this->kategoriModel = new KategoriModel();
    }

    public function index(): void
    {
        $this->view('kategori/index', [
            'judul'  => 'Kelola Kategori',
            'daftar' => $this->kategoriModel->all('nama_kategori ASC'),
        ]);
    }
}
```

### 3. View — `page/kategori/index.php`

Tampilkan tabel sederhana dulu, percantik belakangan.
Selalu cetak data lewat `e()` agar aman dari serangan XSS.

```php
<h1>Kelola Kategori</h1>
<table class="table">
    <?php foreach ($daftar as $k): ?>
        <tr>
            <td><?= e($k['kode_kategori']) ?></td>
            <td><?= e($k['nama_kategori']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
```

### 4. Rute — `index.php`

**Modul belum bisa dibuka sebelum langkah ini.**

```php
'kategori' => [
    'index' => [KategoriController::class, 'index'],
],
```

Buka `index.php?page=kategori` — data seharusnya sudah tampil.

### 5. Menu — `components/menu.php`

Hapus tanda komentar pada blok contoh yang sudah disiapkan.

---

## Urutan Fitur: Tampil Dulu, Bukan Tambah Dulu

Kerjakan **R → C → U → D**, bukan C-R-U-D:

| Urutan | Fitur | Alasan |
|:---:|-------|--------|
| 1 | **Tampil** (Read) | Harus bisa melihat data dulu |
| 2 | **Tambah** (Create) | Baru bisa dibuktikan lewat daftar |
| 3 | **Ubah** (Update) | Pakai form yang **sama** dengan tambah |
| 4 | **Hapus** (Delete) | Paling sederhana, kerjakan terakhir |

**Catatan penting di langkah 3:** satu method `simpan()` cukup untuk tambah
dan ubah sekaligus. Bedakan dengan:

```php
$ubahan = $id > 0;
```

Tidak perlu membuat `simpan_tambah()` dan `simpan_edit()` terpisah.

---

## Aturan Tiap Lapisan

Kalau bingung "kode ini ditaruh di mana?", jawabannya selalu dari tabel ini:

| Lapisan | Tugas | Yang **dilarang** |
|---------|-------|-------------------|
| `page/` | Menampilkan | Query basis data |
| `Controllers/` | Validasi & atur alur | Menulis SQL |
| `Models/` | Ambil & simpan data | Mencetak HTML |

---

## Yang Wajib Disalin Apa Adanya

Dua hal berikut untuk keamanan. Salin sebagai kebiasaan wajib, penjelasannya
menyusul di materi keamanan:

Pada setiap form:

```php
<?= csrfField() ?>
```

Pada setiap method yang memproses POST:

```php
$this->wajibCsrf('index.php?page=kategori');
```

---

## Instalasi

### 1. Impor basis data

Lewat phpMyAdmin: buka tab **Import**, pilih `database/peminjaman_alat.sql`,
klik **Go**. Atau lewat terminal:

```bash
mysql -u root -p < database/peminjaman_alat.sql
```

### 2. Sesuaikan konfigurasi

Bawaan aplikasi sudah cocok dengan XAMPP dan Laragon (user `root` tanpa
password) — **lewati langkah ini** bila demikian.

Bila MySQL Anda memakai password, jangan ubah `config/config.php`. Salin
berkas contohnya lalu sesuaikan salinannya:

```bash
copy config\config.local.contoh.php config\config.local.php
```

### 3. Jalankan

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

---

## Dokumentasi

[`docs/01-ERD.md`](docs/01-ERD.md) — struktur tabel, relasi, dan nama kolom.
Dibutuhkan saat menentukan isi `$fillable` pada model.
