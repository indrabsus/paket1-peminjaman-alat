<?php
/**
 * Halaman daftar kategori.
 *
 * =====================================================================
 * LANGKAH 3a - MEMBUAT VIEW DAFTAR
 * =====================================================================
 * Berkas ini menerima variabel yang dikirim controller lewat
 * $this->view('kategori/index', [...]) pada TODO 6:
 *
 *   string $judul   judul halaman
 *   array  $daftar  seluruh baris kategori dari basis data
 *
 * ATURAN PALING PENTING DI FOLDER page/
 *
 * 1. JANGAN pernah menulis query di sini. Data sudah disiapkan
 *    controller. Berkas ini hanya bertugas menampilkan.
 *
 * 2. SELALU bungkus data dari basis data dengan fungsi e().
 *
 *    Fungsi e() mengubah karakter berbahaya seperti tanda kurung siku
 *    menjadi teks biasa. Tanpa itu, seseorang bisa menyimpan kode
 *    berbahaya ke dalam basis data dan kode tersebut ikut berjalan di
 *    peramban pengguna lain. Serangan ini bernama XSS.
 *
 * Fungsi pembantu yang tersedia:
 *
 *   e($teks)              amankan teks sebelum ditampilkan
 *   potong($teks, 60)     potong teks panjang, beri elipsis
 *   csrfField()           input tersembunyi berisi token keamanan
 *   tanggalIndo($tgl)     ubah 2026-08-18 menjadi 18 Agustus 2026
 * =====================================================================
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Kelola Kategori</h1>
        <p class="subtitle">Pengelompokan alat agar pencarian lebih mudah.</p>
    </div>

    <a href="index.php?page=kategori&aksi=tambah" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-2"></i>Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
<?php
/* ---------------------------------------------------------------------
 * TODO 11 - Tampilkan setiap baris kategori.
 *
 * Hapus seluruh blok komentar ini, lalu tulis kode aslinya.
 * Kerangkanya seperti berikut (perhatikan tanda buka-tutup PHP-nya):
 *
 *   <?php $nomor = 1; ?>
 *   <?php foreach ($daftar as $k): ?>
 *       <tr>
 *           <td class="text-muted"><?= $nomor++ ?></td>
 *           <td><code><?= e($k['kode_kategori']) ?></code></td>
 *           <td class="fw-semibold"><?= e($k['nama_kategori']) ?></td>
 *           <td class="small text-muted"><?= e(potong($k['keterangan'], 60)) ?></td>
 *           <td class="text-end text-nowrap">
 *
 *               TODO 12 diletakkan di sini
 *
 *           </td>
 *       </tr>
 *   <?php endforeach; ?>
 *
 * Nama key seperti 'kode_kategori' harus sama persis dengan nama kolom
 * di basis data. Bila lupa, lihat docs/01-ERD.md bagian tabel kategori.
 *
 * Catatan: perulangan di view memakai bentuk foreach ... endforeach,
 * bukan kurung kurawal. Bentuk ini lebih mudah dibaca saat PHP
 * berselang-seling dengan HTML.
 * ---------------------------------------------------------------------
 */

/* ---------------------------------------------------------------------
 * TODO 12 - Tombol aksi pada kolom terakhir tiap baris.
 *
 * a. Tombol UBAH cukup tautan biasa, karena hanya membuka halaman
 *    dan tidak mengubah data apa pun:
 *
 *      <a href="index.php?page=kategori&aksi=ubah&id=<?= (int) $k['id'] ?>"
 *         class="btn btn-sm btn-outline-primary" title="Ubah">
 *          <i class="fa-solid fa-pen"></i>
 *      </a>
 *
 * b. Tombol HAPUS WAJIB berupa form POST, bukan tautan. Tautan bisa
 *    terbuka tanpa sengaja dan datanya langsung hilang. Perhatikan
 *    tiga bagian wajibnya:
 *
 *      <form method="post" action="index.php?page=kategori&aksi=hapus"
 *            class="d-inline"
 *            data-konfirmasi="Hapus kategori ini?">
 *          <?= csrfField() ?>
 *          <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
 *          <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
 *              <i class="fa-solid fa-trash"></i>
 *          </button>
 *      </form>
 *
 *    - csrfField() menaruh token keamanan; tanpa ini controller menolak
 *    - input hidden memberitahu baris mana yang dihapus
 *    - data-konfirmasi memunculkan kotak "yakin?" sebelum terkirim,
 *      pengaturnya sudah tersedia di assets/js/app.js
 *
 * Perhatikan bahwa id selalu dibungkus (int). Itu memastikan nilainya
 * benar-benar angka, bukan teks sembarangan dari pengguna.
 * ---------------------------------------------------------------------
 */
?>
            </tbody>
        </table>
    </div>
</div>

<?php
/* ---------------------------------------------------------------------
 * TANTANGAN TAMBAHAN - kerjakan setelah TODO 11 dan 12 berjalan.
 *
 * Saat ini tabel tampil kosong melompong bila belum ada data sama
 * sekali. Tambahkan pesan yang lebih ramah dengan membungkus tabelnya:
 *
 *   <?php if (empty($daftar)): ?>
 *       <div class="empty-state">
 *           <i class="fa-solid fa-tags"></i>
 *           Belum ada kategori. Klik "Tambah Kategori" untuk memulai.
 *       </div>
 *   <?php else: ?>
 *
 *       ... seluruh tabelnya di sini ...
 *
 *   <?php endif; ?>
 *
 * Kelas empty-state sudah tersedia di assets/css/style.css.
 * ---------------------------------------------------------------------
 */
?>
