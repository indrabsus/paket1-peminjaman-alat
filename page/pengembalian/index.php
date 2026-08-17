<?php
/**
 * Riwayat pengembalian alat.
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Data Pengembalian</h1>
        <p class="subtitle">Riwayat pengembalian alat beserta denda keterlambatan.</p>
    </div>
    <a href="index.php?page=pengembalian&aksi=proses" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-rotate-left me-2"></i>Proses Pengembalian
    </a>
</div>

<div class="card">

    <!-- ---------------- Filter ---------------- -->
    <div class="card-header">
        <form method="get" action="index.php" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="pengembalian">

            <div class="col-12 col-md-3">
                <label class="form-label small mb-1">Cari</label>
                <input type="search" name="cari" class="form-control form-control-sm"
                       placeholder="Kode atau nama peminjam" value="<?= e($filter['cari']) ?>">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Dari</label>
                <input type="date" name="dari" class="form-control form-control-sm"
                       value="<?= e($filter['dari']) ?>">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Sampai</label>
                <input type="date" name="sampai" class="form-control form-control-sm"
                       value="<?= e($filter['sampai']) ?>">
            </div>

            <div class="col-6 col-md-2">
                <div class="form-check form-switch small mb-1">
                    <input class="form-check-input" type="checkbox" role="switch"
                           id="denda" name="denda" value="1"
                           <?= !empty($filter['hanya_denda']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="denda">Hanya berdenda</label>
                </div>
            </div>

            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fa-solid fa-filter me-1"></i>Filter
                </button>
                <a href="index.php?page=pengembalian" class="btn btn-sm btn-outline-secondary flex-fill">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- ---------------- Tabel ---------------- -->
    <?php if (empty($daftar)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-inbox"></i>
            Belum ada data pengembalian.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Kode Peminjaman</th>
                        <?php if (!Auth::isPeminjam()): ?>
                            <th>Peminjam</th>
                        <?php endif; ?>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Kondisi</th>
                        <th class="text-center">Telat</th>
                        <th class="text-end">Denda</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = ($halaman - 1) * ITEM_PER_HALAMAN + 1; ?>
                    <?php foreach ($daftar as $r): ?>
                        <tr>
                            <td class="text-muted"><?= $nomor++ ?></td>
                            <td><code><?= e($r['kode_peminjaman']) ?></code></td>

                            <?php if (!Auth::isPeminjam()): ?>
                                <td><?= e($r['nama_peminjam']) ?></td>
                            <?php endif; ?>

                            <td><?= tanggalIndo($r['tgl_harus_kembali']) ?></td>
                            <td><?= tanggalIndo($r['tgl_kembali']) ?></td>
                            <td><?= badgeKondisi($r['kondisi_alat']) ?></td>
                            <td class="text-center">
                                <?php $telat = (int) $r['terlambat_hari']; ?>
                                <span class="badge text-bg-<?= $telat > 0 ? 'danger' : 'success' ?>">
                                    <?= $telat ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ((float) $r['denda'] > 0): ?>
                                    <span class="text-danger fw-semibold"><?= rupiah($r['denda']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="index.php?page=pengembalian&aksi=detail&id=<?= (int) $r['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <?php if (Auth::isAdmin()): ?>
                                    <form method="post" action="index.php?page=pengembalian&aksi=hapus"
                                          class="d-inline"
                                          data-konfirmasi="Hapus data pengembalian untuk <?= e($r['kode_peminjaman']) ?>?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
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
