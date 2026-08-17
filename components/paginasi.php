<?php
/**
 * Komponen paginasi.
 *
 * Variabel yang diharapkan sebelum berkas ini di-include:
 *   int $halaman   Halaman aktif.
 *   int $totalHal  Jumlah halaman.
 *   int $total     Jumlah seluruh baris data.
 *
 * Parameter query string lain (cari, filter) dipertahankan otomatis.
 *
 * @package PeminjamanAlat\Components
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$halamanAktif = max(1, (int) ($halaman ?? 1));
$jumlahHal    = max(1, (int) ($totalHal ?? 1));
$jumlahData   = (int) ($total ?? 0);

/**
 * Membangun URL halaman dengan mempertahankan filter yang sedang aktif.
 *
 * @param  int $nomor
 * @return string
 */
$urlHalaman = static function (int $nomor): string {
    $query        = $_GET;
    $query['hal'] = $nomor;
    return 'index.php?' . http_build_query($query);
};

// Tampilkan maksimal 5 nomor halaman di sekitar halaman aktif.
$mulai  = max(1, $halamanAktif - 2);
$selesai = min($jumlahHal, $mulai + 4);
$mulai  = max(1, $selesai - 4);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-3 border-top">
    <div class="small text-muted">
        <?php if ($jumlahData === 0): ?>
            Tidak ada data
        <?php else: ?>
            Menampilkan halaman <strong><?= $halamanAktif ?></strong>
            dari <strong><?= $jumlahHal ?></strong>
            &middot; total <strong><?= $jumlahData ?></strong> data
        <?php endif; ?>
    </div>

    <?php if ($jumlahHal > 1): ?>
        <nav aria-label="Navigasi halaman">
            <ul class="pagination pagination-sm mb-0">

                <li class="page-item<?= $halamanAktif <= 1 ? ' disabled' : '' ?>">
                    <a class="page-link" href="<?= e($urlHalaman(max(1, $halamanAktif - 1))) ?>"
                       aria-label="Sebelumnya">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                </li>

                <?php if ($mulai > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= e($urlHalaman(1)) ?>">1</a>
                    </li>
                    <?php if ($mulai > 2): ?>
                        <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($i = $mulai; $i <= $selesai; $i++): ?>
                    <li class="page-item<?= $i === $halamanAktif ? ' active' : '' ?>">
                        <a class="page-link" href="<?= e($urlHalaman($i)) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($selesai < $jumlahHal): ?>
                    <?php if ($selesai < $jumlahHal - 1): ?>
                        <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                    <?php endif; ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= e($urlHalaman($jumlahHal)) ?>"><?= $jumlahHal ?></a>
                    </li>
                <?php endif; ?>

                <li class="page-item<?= $halamanAktif >= $jumlahHal ? ' disabled' : '' ?>">
                    <a class="page-link" href="<?= e($urlHalaman(min($jumlahHal, $halamanAktif + 1))) ?>"
                       aria-label="Berikutnya">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </li>

            </ul>
        </nav>
    <?php endif; ?>
</div>
