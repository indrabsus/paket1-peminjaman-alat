<?php
/**
 * Rincian satu pengembalian.
 *
 * Variabel dari controller: array $pengembalian, $detailAlat
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$r = $pengembalian;
?>

<div class="page-head">
    <div>
        <h1>Detail Pengembalian</h1>
        <p class="subtitle">
            <code><?= e($r['kode_peminjaman']) ?></code> &middot; <?= e($r['nama_peminjam']) ?>
        </p>
    </div>
    <a href="index.php?page=pengembalian" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row g-3">

    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-circle-info me-2 text-primary"></i>Informasi Pengembalian
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted fw-normal">Kode Peminjaman</dt>
                    <dd class="col-sm-8"><code><?= e($r['kode_peminjaman']) ?></code></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Peminjam</dt>
                    <dd class="col-sm-8"><?= e($r['nama_peminjam']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Tanggal Pinjam</dt>
                    <dd class="col-sm-8"><?= tanggalIndo($r['tgl_pinjam']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Jatuh Tempo</dt>
                    <dd class="col-sm-8"><?= tanggalIndo($r['tgl_harus_kembali']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Tanggal Kembali</dt>
                    <dd class="col-sm-8 fw-semibold"><?= tanggalIndo($r['tgl_kembali']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Kondisi Alat</dt>
                    <dd class="col-sm-8"><?= badgeKondisi($r['kondisi_alat']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Petugas</dt>
                    <dd class="col-sm-8"><?= e($r['nama_petugas'] ?: '-') ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Catatan</dt>
                    <dd class="col-sm-8"><?= nl2br(e($r['catatan'] ?: '-')) ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa-solid fa-calculator me-2 text-danger"></i>Denda
            </div>
            <div class="card-body text-center">
                <?php $telat = (int) $r['terlambat_hari']; ?>

                <div class="display-6 fw-bold <?= (float) $r['denda'] > 0 ? 'text-danger' : 'text-success' ?>">
                    <?= rupiah($r['denda']) ?>
                </div>

                <p class="text-muted small mb-0 mt-2">
                    <?= $telat > 0
                        ? 'Terlambat ' . $telat . ' hari &times; ' . rupiah(DENDA_PER_HARI) . ' per hari'
                        : 'Dikembalikan tepat waktu, tidak ada denda' ?>
                </p>
            </div>
        </div>

        <?php if (Auth::isAdmin()): ?>
            <div class="card">
                <div class="card-header">
                    <i class="fa-solid fa-pen me-2 text-primary"></i>Koreksi Data
                </div>
                <div class="card-body">
                    <form method="post" action="index.php?page=pengembalian&aksi=ubah">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">

                        <div class="mb-3">
                            <label for="kondisi_alat" class="form-label">Kondisi Alat</label>
                            <select class="form-select form-select-sm" id="kondisi_alat" name="kondisi_alat">
                                <?php foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat', 'hilang' => 'Hilang'] as $nilai => $label): ?>
                                    <option value="<?= e($nilai) ?>"
                                        <?= $r['kondisi_alat'] === $nilai ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control form-control-sm" id="catatan" name="catatan"
                                      rows="2"><?= e($r['catatan'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-sm btn-primary w-100">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-toolbox me-2 text-primary"></i>Alat yang Dikembalikan
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width:50px">#</th>
                            <th>Kode</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th class="text-center">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detailAlat as $i => $d): ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td><code><?= e($d['kode_alat']) ?></code></td>
                                <td class="fw-semibold"><?= e($d['nama_alat']) ?></td>
                                <td><span class="badge text-bg-light border"><?= e($d['nama_kategori']) ?></span></td>
                                <td class="text-center"><?= (int) $d['jumlah'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
