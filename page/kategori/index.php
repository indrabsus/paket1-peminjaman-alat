<?php
/**
 * Halaman daftar kategori.
 *
 * Variabel yang dikirim controller:
 *   string $judul   judul halaman
 *   array  $daftar  seluruh baris kategori dari basis data
 *
 * ATURAN PALING PENTING DI FOLDER page/
 *
 * 1. JANGAN pernah menulis query di sini. Data sudah disiapkan
 *    controller. Berkas ini hanya bertugas menampilkan.
 *
 * 2. SELALU bungkus data dari basis data dengan fungsi e(), yang
 *    mengubah karakter berbahaya menjadi teks biasa. Tanpa itu,
 *    seseorang bisa menyimpan kode berbahaya ke basis data dan kode
 *    tersebut ikut berjalan di peramban pengguna lain (serangan XSS).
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

    <?php if (empty($daftar)): ?>

        <div class="empty-state">
            <i class="fa-solid fa-tags"></i>
            Belum ada kategori. Klik "Tambah Kategori" untuk memulai.
        </div>

    <?php else: ?>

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

                    <?php $nomor = 1; ?>
                    <?php foreach ($daftar as $k): ?>
                        <tr>
                            <td class="text-muted"><?= $nomor++ ?></td>
                            <td><code><?= e($k['kode_kategori']) ?></code></td>
                            <td class="fw-semibold"><?= e($k['nama_kategori']) ?></td>
                            <td class="small text-muted"><?= e(potong($k['keterangan'], 60)) ?></td>
                            <td class="text-end text-nowrap">
                                <?php
                                // Tombol Ubah cukup tautan biasa, karena hanya
                                // membuka halaman dan tidak mengubah data.
                                ?>
                                <a href="index.php?page=kategori&aksi=ubah&id=<?= (int) $k['id'] ?>"
                                   class="btn btn-sm btn-outline-primary" title="Ubah">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <?php
                                // Tombol Hapus WAJIB berupa form POST.
                                // Atribut data-konfirmasi memunculkan kotak
                                // "yakin?"; pengaturnya ada di assets/js/app.js.
                                ?>
                                <form method="post" action="index.php?page=kategori&aksi=hapus"
                                      class="d-inline"
                                      data-konfirmasi="Hapus kategori &quot;<?= e($k['nama_kategori']) ?>&quot;?">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>

</div>
