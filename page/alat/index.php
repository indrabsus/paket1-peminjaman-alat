<?php
/**
 * Daftar alat.
 *
 * Admin melihat tombol CRUD; petugas dan peminjam hanya membaca.
 * Peminjam mendapat tombol pintas untuk mengajukan peminjaman.
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1><?= e($judul) ?></h1>
        <p class="subtitle">
            <?= Auth::isPeminjam()
                ? 'Alat yang tersedia untuk dipinjam saat ini.'
                : 'Master data alat beserta ketersediaan stoknya.' ?>
        </p>
    </div>

    <div class="d-flex gap-2">
        <?php if (Auth::isPeminjam()): ?>
            <a href="index.php?page=peminjaman&aksi=ajukan" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-square-plus me-2"></i>Ajukan Peminjaman
            </a>
        <?php endif; ?>

        <?php if (Auth::isAdmin()): ?>
            <a href="index.php?page=alat&aksi=tambah" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus me-2"></i>Tambah Alat
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="card">

    <!-- ---------------- Filter ---------------- -->
    <div class="card-header">
        <form method="get" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="alat">

            <div class="col-12 col-md-4">
                <input type="search" name="cari" class="form-control form-control-sm"
                       placeholder="Cari nama, kode, atau merk…" value="<?= e($cari) ?>">
            </div>

            <div class="col-8 col-md-3">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="0">Semua Kategori</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= (int) $k['id'] ?>"
                            <?= $idKategori === (int) $k['id'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if (Auth::isPeminjam()): ?>
                <div class="col-12 col-md-3">
                    <div class="form-check form-switch small">
                        <input class="form-check-input" type="checkbox" role="switch"
                               id="semua" name="semua" value="1"
                               onchange="this.form.submit()"
                               <?= $hanyaTersedia ? '' : 'checked' ?>>
                        <label class="form-check-label" for="semua">Tampilkan semua alat</label>
                    </div>
                </div>
            <?php endif; ?>

            <div class="col-4 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <a href="index.php?page=alat" class="btn btn-sm btn-outline-secondary flex-fill">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- ---------------- Tabel ---------------- -->
    <?php if (empty($daftar)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-box-open"></i>
            Tidak ada alat yang cocok dengan pencarian.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Kode</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Kondisi</th>
                        <th class="text-center">Tersedia</th>
                        <th>Lokasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = ($halaman - 1) * ITEM_PER_HALAMAN + 1; ?>
                    <?php foreach ($daftar as $a): ?>
                        <?php $tersedia = (int) $a['stok_tersedia']; ?>
                        <tr>
                            <td class="text-muted"><?= $nomor++ ?></td>
                            <td><code><?= e($a['kode_alat']) ?></code></td>
                            <td>
                                <div class="fw-semibold"><?= e($a['nama_alat']) ?></div>
                                <?php if (!empty($a['merk'])): ?>
                                    <div class="small text-muted"><?= e($a['merk']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge text-bg-light border"><?= e($a['nama_kategori']) ?></span></td>
                            <td><?= badgeKondisi($a['kondisi']) ?></td>
                            <td class="text-center">
                                <span class="badge text-bg-<?= $tersedia === 0 ? 'danger' : ($tersedia <= 2 ? 'warning text-dark' : 'success') ?>">
                                    <?= $tersedia ?> / <?= (int) $a['stok'] ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?= e($a['lokasi'] ?: '-') ?></td>
                            <td class="text-end text-nowrap">
                                <a href="index.php?page=alat&aksi=detail&id=<?= (int) $a['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <?php if (Auth::isAdmin()): ?>
                                    <a href="index.php?page=alat&aksi=ubah&id=<?= (int) $a['id'] ?>"
                                       class="btn btn-sm btn-outline-primary" title="Ubah">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form method="post" action="index.php?page=alat&aksi=hapus"
                                          class="d-inline"
                                          data-konfirmasi="Hapus alat &quot;<?= e($a['nama_alat']) ?>&quot;?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php require BASE_PATH . '/components/paginasi.php'; ?>
</div>
