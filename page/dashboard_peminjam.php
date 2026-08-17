<?php
/**
 * Dashboard untuk peminjam.
 *
 * Variabel dari controller: array $statistik, $riwayat, $alatBaru
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$s = $statistik ?? [];
?>

<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p class="subtitle">
            Halo, <?= e(Auth::nama()) ?> &middot; <?= tanggalIndo(date('Y-m-d')) ?>
        </p>
    </div>
    <a href="index.php?page=peminjaman&aksi=ajukan" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-square-plus me-2"></i>Ajukan Peminjaman
    </a>
</div>

<!-- ---------------- Ringkasan peminjaman saya ---------------- -->
<div class="row g-3 mb-4">
    <?php
    $kartu = [
        ['label' => 'Total Pengajuan', 'nilai' => $s['total']    ?? 0, 'ikon' => 'fa-list-check',        'warna' => ''],
        ['label' => 'Menunggu',        'nilai' => $s['menunggu'] ?? 0, 'ikon' => 'fa-hourglass-half',    'warna' => 'border-warning'],
        ['label' => 'Sedang Dipinjam', 'nilai' => $s['dipinjam'] ?? 0, 'ikon' => 'fa-hand-holding-hand', 'warna' => 'border-info'],
        ['label' => 'Selesai',         'nilai' => $s['selesai']  ?? 0, 'ikon' => 'fa-flag-checkered',    'warna' => 'border-success'],
    ];

    foreach ($kartu as $k): ?>
        <div class="col-6 col-xl-3">
            <div class="card stat-card <?= e($k['warna']) ?> h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label"><?= e($k['label']) ?></div>
                        <div class="stat-value"><?= (int) $k['nilai'] ?></div>
                    </div>
                    <i class="fa-solid <?= e($k['ikon']) ?> stat-icon"></i>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">

    <!-- ---------------- Riwayat terbaru ---------------- -->
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Peminjaman Terbaru</span>
                <a href="index.php?page=peminjaman" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>

            <?php if (empty($riwayat)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-inbox"></i>
                    Anda belum pernah mengajukan peminjaman.
                    <div class="mt-3">
                        <a href="index.php?page=peminjaman&aksi=ajukan" class="btn btn-sm btn-primary">
                            Ajukan Sekarang
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat as $p): ?>
                                <tr>
                                    <td><code><?= e($p['kode_peminjaman']) ?></code></td>
                                    <td><?= tanggalIndo($p['tgl_pinjam']) ?></td>
                                    <td>
                                        <?= tanggalIndo($p['tgl_harus_kembali']) ?>
                                        <?php if ($p['status'] === 'disetujui'): ?>
                                            <?php $sisa = sisaHari($p['tgl_harus_kembali']); ?>
                                            <div class="small <?= $sisa < 0 ? 'text-danger fw-semibold' : 'text-muted' ?>">
                                                <?= $sisa < 0
                                                    ? 'Terlambat ' . abs($sisa) . ' hari'
                                                    : 'Sisa ' . $sisa . ' hari' ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= badgeStatus($p['status']) ?></td>
                                    <td class="text-end">
                                        <a href="index.php?page=peminjaman&aksi=detail&id=<?= (int) $p['id'] ?>"
                                           class="btn btn-sm btn-outline-secondary">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ---------------- Alat tersedia ---------------- -->
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-toolbox me-2 text-success"></i>Alat Tersedia</span>
                <a href="index.php?page=alat" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>

            <?php if (empty($alatBaru)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-box-open"></i>
                    Belum ada alat yang tersedia saat ini.
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($alatBaru as $a): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <div class="min-width-0">
                                <div class="fw-semibold text-truncate"><?= e($a['nama_alat']) ?></div>
                                <div class="small text-muted">
                                    <code><?= e($a['kode_alat']) ?></code> &middot; <?= e($a['nama_kategori']) ?>
                                </div>
                            </div>
                            <span class="badge text-bg-success flex-shrink-0">
                                <?= (int) $a['stok_tersedia'] ?> unit
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
