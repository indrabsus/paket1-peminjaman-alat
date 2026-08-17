<?php
/**
 * Laporan peminjaman (petugas & admin).
 *
 * Variabel dari controller: array $daftar, $rekapDenda, $terpopuler;
 *                           string $dari, $sampai, $status
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$qs = http_build_query(['dari' => $dari, 'sampai' => $sampai, 'status' => $status]);
?>

<div class="page-head">
    <div>
        <h1>Laporan Peminjaman</h1>
        <p class="subtitle">
            Periode <?= tanggalIndo($dari) ?> &ndash; <?= tanggalIndo($sampai) ?>
            <?= $status !== '' ? ' &middot; status ' . e($status) : '' ?>
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="index.php?page=laporan&aksi=csv&<?= e($qs) ?>" class="btn btn-outline-success btn-sm">
            <i class="fa-solid fa-file-csv me-2"></i>Ekspor CSV
        </a>
        <a href="index.php?page=laporan&aksi=cetak&<?= e($qs) ?>" target="_blank"
           class="btn btn-primary btn-sm">
            <i class="fa-solid fa-print me-2"></i>Cetak
        </a>
    </div>
</div>

<!-- ---------------- Filter periode ---------------- -->
<div class="card mb-3">
    <div class="card-body">
        <form method="get" action="index.php" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="laporan">

            <div class="col-6 col-md-3">
                <label for="dari" class="form-label small mb-1">Dari Tanggal</label>
                <input type="date" class="form-control form-control-sm" id="dari" name="dari"
                       value="<?= e($dari) ?>">
            </div>

            <div class="col-6 col-md-3">
                <label for="sampai" class="form-label small mb-1">Sampai Tanggal</label>
                <input type="date" class="form-control form-control-sm" id="sampai" name="sampai"
                       value="<?= e($sampai) ?>">
            </div>

            <div class="col-6 col-md-3">
                <label for="status" class="form-label small mb-1">Status</label>
                <select class="form-select form-select-sm" id="status" name="status">
                    <option value="">Semua Status</option>
                    <?php foreach (['diajukan' => 'Diajukan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'selesai' => 'Selesai'] as $nilai => $label): ?>
                        <option value="<?= e($nilai) ?>" <?= $status === $nilai ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fa-solid fa-filter me-1"></i>Terapkan
                </button>
                <a href="index.php?page=laporan" class="btn btn-sm btn-outline-secondary flex-fill">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- ---------------- Ringkasan ---------------- -->
<div class="row g-3 mb-3">
    <?php
    $ringkas = [
        ['label' => 'Total Transaksi',  'nilai' => count($daftar),                              'ikon' => 'fa-list-check',   'warna' => ''],
        ['label' => 'Pengembalian',     'nilai' => (int) ($rekapDenda['jumlah_transaksi'] ?? 0), 'ikon' => 'fa-rotate-left',  'warna' => 'border-info'],
        ['label' => 'Kena Denda',       'nilai' => (int) ($rekapDenda['jumlah_kena_denda'] ?? 0),'ikon' => 'fa-triangle-exclamation', 'warna' => 'border-warning'],
    ];

    foreach ($ringkas as $r): ?>
        <div class="col-6 col-lg-3">
            <div class="card stat-card <?= e($r['warna']) ?> h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label"><?= e($r['label']) ?></div>
                        <div class="stat-value"><?= (int) $r['nilai'] ?></div>
                    </div>
                    <i class="fa-solid <?= e($r['ikon']) ?> stat-icon"></i>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="col-6 col-lg-3">
        <div class="card stat-card border-danger h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Denda</div>
                    <div class="stat-value fs-4 text-danger">
                        <?= rupiah($rekapDenda['total_denda'] ?? 0) ?>
                    </div>
                </div>
                <i class="fa-solid fa-money-bill-wave stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">

    <!-- ---------------- Tabel laporan ---------------- -->
    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-table me-2 text-primary"></i>Rincian Peminjaman
            </div>

            <?php if (empty($daftar)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-folder-open"></i>
                    Tidak ada data pada periode ini.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Kode</th>
                                <th>Peminjam</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th class="text-end">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar as $i => $p): ?>
                                <tr>
                                    <td class="text-muted"><?= $i + 1 ?></td>
                                    <td><code><?= e($p['kode_peminjaman']) ?></code></td>
                                    <td><?= e($p['nama_peminjam']) ?></td>
                                    <td><?= tanggalIndo($p['tgl_pinjam']) ?></td>
                                    <td><?= tanggalIndo($p['tgl_kembali']) ?></td>
                                    <td><?= badgeStatus($p['status']) ?></td>
                                    <td class="text-end">
                                        <?php if ((float) ($p['denda'] ?? 0) > 0): ?>
                                            <span class="text-danger fw-semibold"><?= rupiah($p['denda']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ---------------- Alat terpopuler ---------------- -->
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-ranking-star me-2 text-warning"></i>Alat Paling Sering Dipinjam
            </div>

            <?php if (empty($terpopuler)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-chart-simple"></i>
                    Belum ada data peminjaman.
                </div>
            <?php else: ?>
                <ol class="list-group list-group-numbered list-group-flush">
                    <?php foreach ($terpopuler as $a): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-start gap-2">
                            <div class="min-width-0">
                                <div class="fw-semibold text-truncate"><?= e($a['nama_alat']) ?></div>
                                <div class="small text-muted">
                                    <?= e($a['nama_kategori']) ?> &middot;
                                    <?= (int) $a['frekuensi'] ?>&times; dipinjam
                                </div>
                            </div>
                            <span class="badge text-bg-primary flex-shrink-0">
                                <?= (int) $a['total_dipinjam'] ?> unit
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>
    </div>

</div>
