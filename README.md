# SIPALAT — Kerangka Latihan CRUD

Branch **`starter-murid`** — kerangka awal untuk latihan siswa.

Aplikasi ini sengaja dikosongkan: login, tampilan, paginasi, dan koneksi
basis data sudah jadi, sedangkan **seluruh modul CRUD dihapus** agar dibangun
sendiri oleh siswa.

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

## Berkas Kerangka

Dua modul sudah disiapkan berkas kerangkanya. Struktur kelas, nama method,
dan penjelasannya sudah lengkap — yang dikosongkan hanya isi method,
ditandai `TODO`. Siswa mengisi bagian kosong, bukan menulis dari halaman
putih.

Kerjakan berurutan sesuai nomornya. Cari dengan menekan `Ctrl+F` lalu
ketik `TODO`.

### Modul 1 — Kategori (TODO 1–15)

Modul paling sederhana: tanpa relasi, seluruh isian berupa teks.

| Berkas | TODO | Bagian yang dikerjakan |
|--------|:----:|------------------------|
| `Models/KategoriModel.php` | 1–2 | Nama tabel dan daftar kolom |
| `Models/KategoriModel.php` | 3–4 | *(lanjutan)* `dipakai()`, `kodeBerikutnya()` |
| `Controllers/KategoriController.php` | 5–10 | Konstruktor, tampil, tambah, simpan, ubah, hapus |
| `page/kategori/index.php` | 11–12 | Baris tabel dan tombol aksi |
| `page/kategori/form.php` | 13–15 | Mode form, input tersembunyi, isian |

### Modul 2 — Alat (TODO 16–30)

Kerjakan **setelah** Kategori tuntas. Polanya sama, ditambah tiga hal baru.

| Berkas | TODO | Bagian yang dikerjakan |
|--------|:----:|------------------------|
| `Models/AlatModel.php` | 16–18 | Nama tabel, daftar kolom, baca dari VIEW |
| `Models/AlatModel.php` | 19–20 | *(lanjutan)* `sedangDipinjam()`, penyesuaian stok |
| `Controllers/AlatController.php` | 21–26 | Konstruktor, tampil, tambah, simpan, ubah, hapus |
| `page/alat/index.php` | 27–28 | Baris tabel dan kolom stok berwarna |
| `page/alat/form.php` | 29–30 | Dropdown kategori dan isian lainnya |

**Yang baru di modul ini:**

| Konsep | Muncul di | Penjelasan singkat |
|--------|-----------|--------------------|
| **Relasi & dropdown** | TODO 29 | Yang dilihat pengguna nama kategori, yang dikirim id-nya |
| **VIEW basis data** | TODO 18 | JOIN sudah disiapkan sekali di basis data sebagai `v_alat_lengkap` |
| **Validasi angka & pilihan** | TODO 24 | Stok tidak boleh negatif; isi dropdown wajib diperiksa ulang di server |
| **Kolom diisi trigger** | TODO 17 | `stok_tersedia` diurus basis data, tidak pernah diambil dari form |
| **Menangkap exception** | TODO 20, 24 | Model melempar `RuntimeException`, controller menangkap jadi pesan |

Bagian tersulitnya adalah **TODO 20** — menyesuaikan `stok_tersedia` saat
stok fisik diubah. Contoh kasusnya: alat berstok 10 dengan 3 unit sedang
dipinjam, lalu stok ditambah jadi 15. Stok tersedia yang benar adalah 12,
bukan 15. Beri waktu lebih untuk bagian ini.

**Rute kedua modul sengaja belum didaftarkan.** Mendaftarkan rute di
`index.php` adalah langkah 4 yang harus dikerjakan sendiri — itulah bagian
yang mengajarkan cara kerja router.

Bila macet, lihat versi jadinya tanpa perlu berpindah branch:

```bash
git show main:Controllers/KategoriController.php
git show main:Models/AlatModel.php
```

Untuk modul Kategori tersedia pula kunci jawaban bertahap per pertemuan:

| Branch | Pertemuan |
|--------|-----------|
| `jawaban-p2-read` | 2 — tampil data |
| `jawaban-p3-create` | 3 — tambah data |
| `jawaban-p4-update` | 4 — ubah data |
| `jawaban-p5-delete` | 5 — hapus data |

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
