<?php
/**
 * Halaman kesalahan umum (403 / 404).
 *
 * Variabel yang diharapkan:
 *   string $judul
 *   string $pesan
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$kode = str_contains($judul ?? '', '403') ? '403' : '404';
?>

<div class="d-flex align-items-center justify-content-center flex-grow-1">
    <div class="text-center py-5">
        <div class="display-1 fw-bold text-secondary opacity-25"><?= e($kode) ?></div>

        <i class="fa-solid <?= $kode === '403' ? 'fa-ban' : 'fa-magnifying-glass' ?>
                  fa-2x text-secondary mb-3"></i>

        <h1 class="h4 fw-bold"><?= e($judul ?? 'Terjadi Kesalahan') ?></h1>

        <p class="text-muted mb-4">
            <?= e($pesan ?? 'Halaman yang Anda cari tidak dapat diakses.') ?>
        </p>

        <a href="index.php?page=dashboard" class="btn btn-primary">
            <i class="fa-solid fa-house me-2"></i>Kembali ke Dashboard
        </a>
    </div>
</div>
