<?php
/**
 * Dashboard untuk admin dan petugas.
 *
 * Variabel dari controller:
 *   array $statistik, $menunggu, $terlambat, $stokMenipis, $perRole,
 *         $rekapBulan, $logTerbaru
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
            Selamat datang, <?= e(Auth::nama()) ?> &middot; <?= tanggalIndo(date('Y-m-d')) ?>
        </p>
    </div>
    <?php if (Auth::isPetugas()): ?>
        <a href="index.php?page=peminjaman&aksi=persetujuan" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-clipboard-check me-2"></i>Proses Persetujuan
        </a>
    <?php endif; ?>
</div>

<!-- ---------------- Kartu statistik ---------------- -->
<div class="row g-3 mb-4">
    <?php
    $kartu = [
        ['label' => 'Total Alat',        'nilai' => $s['total_alat']  ?? 0, 'ikon' => 'fa-toolbox',           'warna' => ''],
        ['label' => 'Menunggu Approval', 'nilai' => $s['menunggu']    ?? 0, 'ikon' => 'fa-hourglass-half',    'warna' => 'border-warning'],
        ['label' => 'Sedang Dipinjam',   'nilai' => $s['dipinjam']    ?? 0, 'ikon' => 'fa-hand-holding-hand', 'warna' => 'border-info'],
        ['label' => 'Selesai',           'nilai' => $s['selesai']     ?? 0, 'ikon' => 'fa-flag-checkered',    'warna' => 'border-success'],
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

    <!-- ---------------- Menunggu persetujuan ---------------- -->
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-hourglass-half me-2 text-warning"></i>Menunggu Persetujuan</span>
                <a href="index.php?page=peminjaman&aksi=persetujuan" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            <?php if (empty($menunggu)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-inbox"></i>
                    Tidak ada pengajuan yang menunggu persetujuan.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Peminjam</th>
                                <th>Tgl Pinjam</th>
                                <th class="text-center">Alat</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menunggu as $p): ?>
                                <tr>
                                    <td><code><?= e($p['kode_peminjaman']) ?></code></td>
                                    <td><?= e($p['nama_peminjam']) ?></td>
                                    <td><?= tanggalIndo($p['tgl_pinjam']) ?></td>
                                    <td class="text-center">
                                        <span class="badge text-bg-secondary"><?= (int) $p['total_alat'] ?></span>
                                    </td>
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

    <!-- ---------------- Peminjaman terlambat ---------------- -->
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-triangle-exclamation me-2 text-danger"></i>Melewati Jatuh Tempo
            </div>

            <?php if (empty($terlambat)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-circle-check"></i>
                    Tidak ada peminjaman yang terlambat.
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($terlambat as $t): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="min-width-0">
                                <div class="fw-semibold text-truncate"><?= e($t['nama_peminjam']) ?></div>
                                <div class="small text-muted">
                                    <code><?= e($t['kode_peminjaman']) ?></code>
                                    &middot; jatuh tempo <?= tanggalIndo($t['tgl_harus_kembali']) ?>
                                </div>
                            </div>
                            <span class="badge text-bg-danger flex-shrink-0">
                                <?= (int) $t['hari_telat'] ?> hari
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ---------------- Stok menipis ---------------- -->
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-boxes-stacked me-2 text-warning"></i>Stok Menipis
            </div>

            <?php if (empty($stokMenipis)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-circle-check"></i>
                    Seluruh stok alat dalam kondisi aman.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th class="text-center">Tersedia</th>
                                <th class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stokMenipis as $a): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= e($a['nama_alat']) ?></div>
                                        <div class="small text-muted"><?= e($a['nama_kategori']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge text-bg-<?= (int) $a['stok_tersedia'] === 0 ? 'danger' : 'warning text-dark' ?>">
                                            <?= (int) $a['stok_tersedia'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center text-muted"><?= (int) $a['stok'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ---------------- Grafik peminjaman bulanan ---------------- -->
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-chart-simple me-2 text-primary"></i>
                Peminjaman per Bulan <?= date('Y') ?>
            </div>
            <div class="card-body">
                <?php
                $namaBulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
                $puncak    = max(1, max($rekapBulan ?? [1]));
                ?>
                <div class="d-flex align-items-end justify-content-between gap-1" style="height: 170px;">
                    <?php foreach (($rekapBulan ?? []) as $bulan => $jumlah): ?>
                        <?php $tinggi = max(4, (int) round($jumlah / $puncak * 140)); ?>
                        <div class="d-flex flex-column align-items-center flex-fill">
                            <div class="small text-muted mb-1"><?= $jumlah > 0 ? (int) $jumlah : '' ?></div>
                            <div class="w-100 rounded-top"
                                 style="height: <?= $tinggi ?>px; background-color: var(--sipalat-accent); opacity: <?= $jumlah > 0 ? '1' : '.25' ?>;"
                                 title="<?= e($namaBulan[$bulan - 1]) ?>: <?= (int) $jumlah ?> peminjaman"></div>
                            <div class="small text-muted mt-1"><?= e($namaBulan[$bulan - 1]) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ---------------- Log aktifitas (khusus admin) ---------------- -->
    <?php if (Auth::isAdmin()): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-clock-rotate-left me-2 text-secondary"></i>Aktifitas Terbaru</span>
                    <a href="index.php?page=log" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>

                <?php if (empty($logTerbaru)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-clock"></i>
                        Belum ada aktifitas tercatat.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Pengguna</th>
                                    <th>Modul</th>
                                    <th>Aksi</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logTerbaru as $l): ?>
                                    <tr>
                                        <td class="text-nowrap small text-muted">
                                            <?= tanggalIndo($l['waktu'], true) ?>
                                        </td>
                                        <td><?= e($l['nama_user'] ?? 'Sistem') ?></td>
                                        <td><span class="badge text-bg-light border"><?= e($l['modul']) ?></span></td>
                                        <td><?= e($l['aksi']) ?></td>
                                        <td class="small"><?= e(potong($l['keterangan'], 70)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

</div>
