<?php
/**
 * Daftar peminjaman aktif yang siap dikembalikan.
 *
 * Variabel dari controller: array $daftar; string $hariIni
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Proses Pengembalian</h1>
        <p class="subtitle">
            <?= Auth::isPeminjam()
                ? 'Alat yang sedang Anda pinjam dan siap dikembalikan.'
                : 'Seluruh peminjaman aktif yang menunggu pengembalian.' ?>
        </p>
    </div>
    <a href="index.php?page=pengembalian" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-list me-2"></i>Riwayat Pengembalian
    </a>
</div>

<?php if (empty($daftar)): ?>
    <div class="card">
        <div class="empty-state">
            <i class="fa-solid fa-circle-check"></i>
            Tidak ada alat yang sedang dipinjam.
        </div>
    </div>
<?php else: ?>

    <div class="card">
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
                        <th>Keterlambatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $i => $p): ?>
                        <?php $sisa = sisaHari($p['tgl_harus_kembali']); ?>
                        <tr class="<?= $sisa < 0 ? 'table-danger' : '' ?>">
                            <td class="text-muted"><?= $i + 1 ?></td>
                            <td><code><?= e($p['kode_peminjaman']) ?></code></td>

                            <?php if (!Auth::isPeminjam()): ?>
                                <td><?= e($p['nama_peminjam']) ?></td>
                            <?php endif; ?>

                            <td><?= tanggalIndo($p['tgl_pinjam']) ?></td>
                            <td><?= tanggalIndo($p['tgl_harus_kembali']) ?></td>
                            <td class="text-center">
                                <span class="badge text-bg-light border"><?= (int) $p['total_alat'] ?></span>
                            </td>
                            <td>
                                <?php if ($sisa < 0): ?>
                                    <span class="badge text-bg-danger">
                                        Telat <?= abs($sisa) ?> hari
                                    </span>
                                    <div class="small text-danger mt-1">
                                        Estimasi denda <?= rupiah(abs($sisa) * DENDA_PER_HARI) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge text-bg-success">Sisa <?= $sisa ?> hari</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="index.php?page=peminjaman&aksi=detail&id=<?= (int) $p['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="index.php?page=pengembalian&aksi=form&id=<?= (int) $p['id'] ?>"
                                   class="btn btn-sm btn-success">
                                    <i class="fa-solid fa-rotate-left me-1"></i>Kembalikan
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>
