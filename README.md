# SIPALAT — Kunci Jawaban Pertemuan 5

Branch **`jawaban-p5-delete`** — modul Kategori **lengkap**.

| | |
|---|---|
| **Materi** | Pertemuan 5 — DELETE (hapus data) |
| **TODO terisi** | 1–15 (seluruhnya) |

## Yang ditambahkan di pertemuan ini

| Berkas | Isi |
|--------|-----|
| `Models/KategoriModel.php` | `dipakai()` dan `kodeBerikutnya()` |
| `Controllers/KategoriController.php` | `hapus()`, kode otomatis pada `tambah()` |
| `page/kategori/index.php` | tombol Hapus berupa form POST |
| `index.php` | rute `hapus` |

## Dua pelajaran utama

**1. Menghapus memakai POST, bukan tautan.**

Tautan bisa terbuka tanpa sengaja — ter-klik dua kali, dibuka perayap web,
atau di-*prefetch* peramban. Data langsung hilang tanpa konfirmasi. Karena
itu tombol Hapus dibungkus form:

```php
<form method="post" action="index.php?page=kategori&aksi=hapus"
      class="d-inline" data-konfirmasi="Hapus kategori ini?">
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
    <button type="submit" class="btn btn-sm btn-outline-danger">
        <i class="fa-solid fa-trash"></i>
    </button>
</form>
```

Atribut `data-konfirmasi` memunculkan kotak "yakin?" secara otomatis;
pengaturnya sudah tersedia di `assets/js/app.js`.

**2. Periksa dulu sebelum menghapus.**

Kategori yang masih memiliki alat tidak boleh dihapus, karena alatnya akan
menjadi "yatim" tanpa kategori. Method `dipakai()` memeriksanya lebih dulu.

Basis data sebenarnya sudah menahan lewat `FOREIGN KEY ... ON DELETE
RESTRICT`. Tetapi tanpa pemeriksaan di aplikasi, pengguna hanya akan
melihat pesan galat SQL yang membingungkan. Dua lapis pengaman ini saling
melengkapi: aplikasi memberi pesan yang ramah, basis data menjadi jaring
pengaman terakhir.

## Modul Kategori selesai

Setelah pertemuan ini, siswa sudah menguasai pola lengkapnya. Modul
berikutnya tinggal mengulang pola yang sama:

| Modul | Tambahan yang dipelajari |
|-------|--------------------------|
| **Alat** | dropdown relasi ke kategori, validasi angka |
| **User** | hash password, jangan tampilkan password lama |

## Membandingkan dengan tahap sebelumnya

```bash
git diff jawaban-p4-update jawaban-p5-delete
```

Atau lihat perjalanan lengkapnya dari kerangka kosong:

```bash
git diff starter-murid jawaban-p5-delete
```

## Tahap lainnya

| Branch | Pertemuan |
|--------|-----------|
| `starter-murid` | kerangka kosong berisi TODO |
| `jawaban-p2-read` | 2 — tampil data |
| `jawaban-p3-create` | 3 — tambah data |
| `jawaban-p4-update` | 4 — ubah data |
| **`jawaban-p5-delete`** | **5 — hapus data (branch ini)** |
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
