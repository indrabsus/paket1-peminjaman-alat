<?php
/**
 * Rincian satu alat.
 *
 * Variabel dari controller: array $alat
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$tersedia = (int) $alat['stok_tersedia'];
$dipinjam = (int) $alat['stok'] - $tersedia;
?>

<div class="page-head">
    <div>
        <h1><?= e($alat['nama_alat']) ?></h1>
        <p class="subtitle">
            <code><?= e($alat['kode_alat']) ?></code> &middot; <?= e($alat['nama_kategori']) ?>
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="index.php?page=alat" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali
        </a>
        <?php if (Auth::isAdmin()): ?>
            <a href="index.php?page=alat&aksi=ubah&id=<?= (int) $alat['id'] ?>"
               class="btn btn-primary btn-sm">
                <i class="fa-solid fa-pen me-2"></i>Ubah
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">

    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-circle-info me-2 text-primary"></i>Informasi Alat
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted fw-normal">Kode Alat</dt>
                    <dd class="col-sm-8"><code><?= e($alat['kode_alat']) ?></code></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Nama Alat</dt>
                    <dd class="col-sm-8 fw-semibold"><?= e($alat['nama_alat']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Kategori</dt>
                    <dd class="col-sm-8"><?= e($alat['nama_kategori']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Merk</dt>
                    <dd class="col-sm-8"><?= e($alat['merk'] ?: '-') ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Kondisi</dt>
                    <dd class="col-sm-8"><?= badgeKondisi($alat['kondisi']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Lokasi</dt>
                    <dd class="col-sm-8"><?= e($alat['lokasi'] ?: '-') ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-boxes-stacked me-2 text-warning"></i>Ketersediaan
            </div>
            <div class="card-body text-center">
                <div class="display-5 fw-bold <?= $tersedia === 0 ? 'text-danger' : 'text-success' ?>">
                    <?= $tersedia ?>
                </div>
                <div class="text-muted small mb-3">unit tersedia dari <?= (int) $alat['stok'] ?> unit</div>

                <?php $persen = (int) $alat['stok'] > 0 ? round($tersedia / (int) $alat['stok'] * 100) : 0; ?>
                <div class="progress" style="height:8px;">
                    <div class="progress-bar bg-<?= $tersedia === 0 ? 'danger' : ($persen <= 30 ? 'warning' : 'success') ?>"
                         role="progressbar" style="width: <?= $persen ?>%"
                         aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>

                <div class="d-flex justify-content-between small text-muted mt-2">
                    <span>Dipinjam: <strong><?= $dipinjam ?></strong></span>
                    <span>Total: <strong><?= (int) $alat['stok'] ?></strong></span>
                </div>

                <?php if (Auth::isPeminjam() && $tersedia > 0 && $alat['kondisi'] !== 'rusak_berat'): ?>
                    <a href="index.php?page=peminjaman&aksi=ajukan"
                       class="btn btn-primary w-100 mt-3">
                        <i class="fa-solid fa-square-plus me-2"></i>Ajukan Peminjaman
                    </a>
                <?php elseif (Auth::isPeminjam()): ?>
                    <button class="btn btn-secondary w-100 mt-3" disabled>
                        Tidak tersedia
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!empty($alat['spesifikasi'])): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="fa-solid fa-list me-2 text-secondary"></i>Spesifikasi
                </div>
                <div class="card-body">
                    <p class="mb-0"><?= nl2br(e($alat['spesifikasi'])) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>
