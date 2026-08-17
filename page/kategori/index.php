<?php
/**
 * Daftar kategori alat (khusus admin).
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

    <div class="card-header">
        <form method="get" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="kategori">

            <div class="col-12 col-md-6">
                <input type="search" name="cari" class="form-control form-control-sm"
                       placeholder="Cari kode atau nama kategori…" value="<?= e($cari) ?>">
            </div>

            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fa-solid fa-magnifying-glass me-1"></i>Cari
                </button>
                <a href="index.php?page=kategori" class="btn btn-sm btn-outline-secondary flex-fill">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <?php if (empty($daftar)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-tags"></i>
            Belum ada kategori yang cocok.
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
                        <th class="text-center">Jumlah Alat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = ($halaman - 1) * ITEM_PER_HALAMAN + 1; ?>
                    <?php foreach ($daftar as $k): ?>
                        <tr>
                            <td class="text-muted"><?= $nomor++ ?></td>
                            <td><code><?= e($k['kode_kategori']) ?></code></td>
                            <td class="fw-semibold"><?= e($k['nama_kategori']) ?></td>
                            <td class="small text-muted"><?= e(potong($k['keterangan'], 60)) ?></td>
                            <td class="text-center">
                                <span class="badge text-bg-light border"><?= (int) $k['jumlah_alat'] ?></span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="index.php?page=kategori&aksi=ubah&id=<?= (int) $k['id'] ?>"
                                   class="btn btn-sm btn-outline-primary" title="Ubah">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form method="post" action="index.php?page=kategori&aksi=hapus"
                                      class="d-inline"
                                      data-konfirmasi="Hapus kategori &quot;<?= e($k['nama_kategori']) ?>&quot;?">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"
                                            <?= (int) $k['jumlah_alat'] > 0 ? 'disabled' : '' ?>>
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

    <?php require BASE_PATH . '/components/paginasi.php'; ?>
</div>
