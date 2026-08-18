<?php
/**
 * Halaman daftar alat.
 *
 * Variabel yang dikirim controller:
 *   string $judul   judul halaman
 *   array  $daftar  baris alat dari view v_alat_lengkap
 *
 * Karena datanya diambil dari VIEW, setiap baris sudah memuat
 * `nama_kategori` — tidak perlu query tambahan di sini.
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Kelola Alat</h1>
        <p class="subtitle">Data alat beserta ketersediaan stoknya.</p>
    </div>

    <a href="index.php?page=alat&aksi=tambah" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-2"></i>Tambah Alat
    </a>
</div>

<div class="card">

    <?php if (empty($daftar)): ?>

        <div class="empty-state">
            <i class="fa-solid fa-box-open"></i>
            Belum ada alat. Klik "Tambah Alat" untuk memulai.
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
                        <th class="text-center">Stok</th>
                        <th>Lokasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    <?php $nomor = 1; ?>
                    <?php foreach ($daftar as $a): ?>
                        <tr>
                            <td class="text-muted"><?= $nomor++ ?></td>
                            <td><code><?= e($a['kode_alat']) ?></code></td>
                            <td>
                                <div class="fw-semibold"><?= e($a['nama_alat']) ?></div>
                                <?php if (!empty($a['merk'])): ?>
                                    <div class="small text-muted"><?= e($a['merk']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge text-bg-light border"><?= e($a['nama_kategori']) ?></span>
                            </td>
                            <td><?= badgeKondisi($a['kondisi']) ?></td>

                            <td class="text-center">
                                <?php
                                // Stok tersedia dibanding stok fisik, misalnya "7 / 10".
                                // Warnanya ikut berubah supaya stok menipis langsung
                                // terlihat: habis merah, dua ke bawah kuning, sisanya hijau.
                                $tersedia = (int) $a['stok_tersedia'];
                                ?>
                                <span class="badge text-bg-<?= $tersedia === 0
                                      ? 'danger'
                                      : ($tersedia <= 2 ? 'warning text-dark' : 'success') ?>">
                                    <?= $tersedia ?> / <?= (int) $a['stok'] ?>
                                </span>
                            </td>

                            <?php
                            // Tanda ?: menampilkan '-' bila lokasinya kosong,
                            // supaya tabel tidak terlihat bolong.
                            ?>
                            <td class="small text-muted"><?= e($a['lokasi'] ?: '-') ?></td>

                            <td class="text-end text-nowrap">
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
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>

</div>
