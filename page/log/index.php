<?php
/**
 * Log aktifitas pengguna (khusus admin).
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$warnaAksi = [
    'login'       => 'success',
    'logout'      => 'secondary',
    'login_gagal' => 'danger',
    'tambah'      => 'primary',
    'ubah'        => 'info',
    'hapus'       => 'danger',
    'approve'     => 'success',
    'tolak'       => 'warning text-dark',
    'kembali'     => 'success',
    'batal'       => 'warning text-dark',
    'cetak'       => 'secondary',
    'ekspor'      => 'secondary',
];
?>

<div class="page-head">
    <div>
        <h1>Log Aktifitas</h1>
        <p class="subtitle">Jejak audit seluruh aksi penting di dalam sistem.</p>
    </div>

    <form method="post" action="index.php?page=log&aksi=bersihkan" class="d-flex gap-2"
          data-konfirmasi="Hapus seluruh log yang lebih tua dari 90 hari?">
        <?= csrfField() ?>
        <input type="hidden" name="hari" value="90">
        <button type="submit" class="btn btn-outline-danger btn-sm">
            <i class="fa-solid fa-broom me-2"></i>Bersihkan Log Lama
        </button>
    </form>
</div>

<div class="card">

    <!-- ---------------- Filter ---------------- -->
    <div class="card-header">
        <form method="get" action="index.php" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="log">

            <div class="col-12 col-md-3">
                <label class="form-label small mb-1">Cari</label>
                <input type="search" name="cari" class="form-control form-control-sm"
                       placeholder="Keterangan atau nama" value="<?= e($filter['cari']) ?>">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Modul</label>
                <select name="modul" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <?php foreach ($modulList as $m): ?>
                        <option value="<?= e($m) ?>" <?= $filter['modul'] === $m ? 'selected' : '' ?>>
                            <?= e(ucfirst($m)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small mb-1">Pengguna</label>
                <select name="user" class="form-select form-select-sm">
                    <option value="0">Semua</option>
                    <?php foreach ($userList as $u): ?>
                        <option value="<?= (int) $u['id'] ?>"
                            <?= (int) $filter['id_user'] === (int) $u['id'] ? 'selected' : '' ?>>
                            <?= e($u['nama']) ?>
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

            <div class="col-12 col-md-1 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fa-solid fa-filter"></i>
                </button>
                <a href="index.php?page=log" class="btn btn-sm btn-outline-secondary flex-fill">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- ---------------- Tabel ---------------- -->
    <?php if (empty($daftar)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-clock"></i>
            Tidak ada log yang cocok dengan filter.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = ($halaman - 1) * 20 + 1; ?>
                    <?php foreach ($daftar as $l): ?>
                        <tr>
                            <td class="text-muted"><?= $nomor++ ?></td>
                            <td class="text-nowrap small"><?= tanggalIndo($l['waktu'], true) ?></td>
                            <td>
                                <?php if (!empty($l['nama_user'])): ?>
                                    <div class="fw-semibold"><?= e($l['nama_user']) ?></div>
                                    <div class="small text-muted">@<?= e($l['username']) ?></div>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">Sistem</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge text-bg-light border"><?= e($l['modul']) ?></span></td>
                            <td>
                                <span class="badge text-bg-<?= e($warnaAksi[$l['aksi']] ?? 'secondary') ?>">
                                    <?= e($l['aksi']) ?>
                                </span>
                            </td>
                            <td class="small"><?= e($l['keterangan'] ?: '-') ?></td>
                            <td class="small text-muted"><?= e($l['ip_address'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php require BASE_PATH . '/components/paginasi.php'; ?>
</div>
