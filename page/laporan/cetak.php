<?php
/**
 * Versi siap cetak laporan peminjaman (tanpa layout aplikasi).
 *
 * Variabel dari controller: array $daftar, $rekapDenda;
 *                           string $dari, $sampai, $status
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$totalDenda = 0.0;
foreach ($daftar as $baris) {
    $totalDenda += (float) ($baris['denda'] ?? 0);
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Peminjaman <?= e($dari) ?> s/d <?= e($sampai) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        body { background: #fff; }
        .kop { border-bottom: 3px double #000; }
        @page { size: A4 landscape; margin: 12mm; }
    </style>
</head>
<body>

<div class="container-fluid py-4">

    <!-- ---------------- Tombol aksi (tidak ikut tercetak) ---------------- -->
    <div class="no-print d-flex justify-content-end gap-2 mb-4">
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-print me-2"></i>Cetak
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Tutup</button>
    </div>

    <!-- ---------------- Kop laporan ---------------- -->
    <div class="kop text-center pb-3 mb-4">
        <h4 class="mb-1 fw-bold text-uppercase"><?= e(APP_LONGNAME) ?></h4>
        <div class="small">Laporan Data Peminjaman Alat</div>
        <div class="small text-muted">
            Periode <?= tanggalIndo($dari) ?> s/d <?= tanggalIndo($sampai) ?>
            <?= $status !== '' ? ' &middot; Status: ' . e(ucfirst($status)) : '' ?>
        </div>
    </div>

    <!-- ---------------- Tabel ---------------- -->
    <table class="table table-bordered table-sm align-middle">
        <thead>
            <tr>
                <th style="width:40px">No</th>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Tgl Kembali</th>
                <th class="text-center">Alat</th>
                <th>Status</th>
                <th>Petugas</th>
                <th class="text-center">Telat</th>
                <th class="text-end">Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftar)): ?>
                <tr>
                    <td colspan="11" class="text-center text-muted py-4">
                        Tidak ada data pada periode ini.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($daftar as $i => $p): ?>
                    <tr>
                        <td class="text-center"><?= $i + 1 ?></td>
                        <td><?= e($p['kode_peminjaman']) ?></td>
                        <td><?= e($p['nama_peminjam']) ?></td>
                        <td><?= tanggalIndo($p['tgl_pinjam']) ?></td>
                        <td><?= tanggalIndo($p['tgl_harus_kembali']) ?></td>
                        <td><?= tanggalIndo($p['tgl_kembali']) ?></td>
                        <td class="text-center"><?= (int) $p['total_alat'] ?></td>
                        <td><?= e(ucfirst($p['status'])) ?></td>
                        <td><?= e($p['nama_petugas'] ?: '-') ?></td>
                        <td class="text-center"><?= (int) ($p['terlambat_hari'] ?? 0) ?></td>
                        <td class="text-end"><?= rupiah($p['denda'] ?? 0) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <?php if (!empty($daftar)): ?>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="10" class="text-end">Total Denda</td>
                    <td class="text-end"><?= rupiah($totalDenda) ?></td>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>

    <!-- ---------------- Ringkasan ---------------- -->
    <div class="row mt-4">
        <div class="col-6">
            <table class="table table-sm table-borderless small" style="max-width:340px">
                <tr>
                    <td class="text-muted">Jumlah transaksi</td>
                    <td>: <strong><?= count($daftar) ?></strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Jumlah pengembalian</td>
                    <td>: <strong><?= (int) ($rekapDenda['jumlah_transaksi'] ?? 0) ?></strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Terkena denda</td>
                    <td>: <strong><?= (int) ($rekapDenda['jumlah_kena_denda'] ?? 0) ?></strong></td>
                </tr>
                <tr>
                    <td class="text-muted">Total hari keterlambatan</td>
                    <td>: <strong><?= (int) ($rekapDenda['total_hari_telat'] ?? 0) ?> hari</strong></td>
                </tr>
            </table>
        </div>

        <!-- ---------------- Tanda tangan ---------------- -->
        <div class="col-6 text-end">
            <div class="d-inline-block text-center" style="min-width:220px">
                <div class="small">
                    Dicetak pada <?= tanggalIndo(date('Y-m-d'), true) ?>
                </div>
                <div class="mt-1 mb-5 small">Petugas,</div>
                <div class="fw-semibold border-top pt-1"><?= e(Auth::nama()) ?></div>
            </div>
        </div>
    </div>

</div>

<script>
    // Buka dialog cetak secara otomatis begitu halaman siap.
    window.addEventListener('load', function () {
        window.print();
    });
</script>
</body>
</html>
