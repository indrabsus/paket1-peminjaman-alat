<?php
/**
 * Daftar peminjaman.
 *
 * Peminjam hanya melihat datanya sendiri; petugas dan admin melihat semua.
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
                ? 'Riwayat seluruh pengajuan peminjaman Anda.'
                : 'Seluruh transaksi peminjaman alat.' ?>
        </p>
    </div>

    <div class="d-flex gap-2">
        <?php if (Auth::hasRole(ROLE_PEMINJAM, ROLE_ADMIN)): ?>
            <a href="index.php?page=peminjaman&aksi=ajukan" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-square-plus me-2"></i>Ajukan Peminjaman
            </a>
        <?php endif; ?>

        <?php if (Auth::hasRole(ROLE_PETUGAS, ROLE_ADMIN)): ?>
            <a href="index.php?page=peminjaman&aksi=persetujuan" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-clipboard-check me-2"></i>Persetujuan
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="card">

    <!-- ---------------- Filter ---------------- -->
    <div class="card-header">
        <form method="get" action="index.php" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="peminjaman">

            <div class="col-12 col-md-3">
                <label class="form-label small mb-1">Cari</label>
                <input type="search" name="cari" class="form-control form-control-sm"
                       placeholder="Kode atau nama peminjam" value="<?= e($filter['cari']) ?>">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <?php foreach (['diajukan' => 'Diajukan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'selesai' => 'Selesai'] as $nilai => $label): ?>
                        <option value="<?= e($nilai) ?>" <?= $filter['status'] === $nilai ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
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

            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fa-solid fa-filter me-1"></i>Filter
                </button>
                <a href="index.php?page=peminjaman" class="btn btn-sm btn-outline-secondary flex-fill">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- ---------------- Tabel ---------------- -->
    <?php if (empty($daftar)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-inbox"></i>
            Belum ada data peminjaman yang cocok.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Kode</th>
                        <?php if (!Auth::isPeminjam()): ?>
                            <th>Peminjam</th>
                        <?php endif; ?>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-center">Alat</th>
                        <th>Status</th>
                        <th class="text-end">Denda</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = ($halaman - 1) * ITEM_PER_HALAMAN + 1; ?>
                    <?php foreach ($daftar as $p): ?>
                        <tr>
                            <td class="text-muted"><?= $nomor++ ?></td>
                            <td><code><?= e($p['kode_peminjaman']) ?></code></td>

                            <?php if (!Auth::isPeminjam()): ?>
                                <td><?= e($p['nama_peminjam']) ?></td>
                            <?php endif; ?>

                            <td><?= tanggalIndo($p['tgl_pinjam']) ?></td>
                            <td>
                                <?= tanggalIndo($p['tgl_harus_kembali']) ?>
                                <?php if ($p['status'] === 'disetujui'): ?>
                                    <?php $sisa = sisaHari($p['tgl_harus_kembali']); ?>
                                    <div class="small <?= $sisa < 0 ? 'text-danger fw-semibold' : 'text-muted' ?>">
                                        <?= $sisa < 0
                                            ? 'Telat ' . abs($sisa) . ' hari'
                                            : 'Sisa ' . $sisa . ' hari' ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge text-bg-light border"><?= (int) $p['total_alat'] ?></span>
                            </td>
                            <td><?= badgeStatus($p['status']) ?></td>
                            <td class="text-end">
                                <?php if ((float) ($p['denda'] ?? 0) > 0): ?>
                                    <span class="text-danger fw-semibold"><?= rupiah($p['denda']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="index.php?page=peminjaman&aksi=detail&id=<?= (int) $p['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <?php if (Auth::isPeminjam() && $p['status'] === 'diajukan'): ?>
                                    <form method="post" action="index.php?page=peminjaman&aksi=batal"
                                          class="d-inline"
                                          data-konfirmasi="Batalkan pengajuan <?= e($p['kode_peminjaman']) ?>?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Batalkan">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if (Auth::isAdmin()): ?>
                                    <form method="post" action="index.php?page=peminjaman&aksi=hapus"
                                          class="d-inline"
                                          data-konfirmasi="Hapus peminjaman <?= e($p['kode_peminjaman']) ?> beserta seluruh detailnya?">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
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
