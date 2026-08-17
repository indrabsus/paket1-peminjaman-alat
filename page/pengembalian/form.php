<?php
/**
 * Formulir pengembalian alat dengan simulasi denda.
 *
 * Variabel dari controller: array $peminjaman, $detailAlat, $simulasi;
 *                           string $hariIni
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$p = $peminjaman;
?>

<div class="page-head">
    <div>
        <h1>Form Pengembalian</h1>
        <p class="subtitle">
            <code><?= e($p['kode_peminjaman']) ?></code> &middot; <?= e($p['nama_peminjam']) ?>
        </p>
    </div>
    <a href="index.php?page=pengembalian&aksi=proses" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<form method="post" action="index.php?page=pengembalian&aksi=simpan">
    <?= csrfField() ?>
    <input type="hidden" name="id_peminjaman" value="<?= (int) $p['id'] ?>">

    <div class="row g-3">

        <!-- ---------------- Data pengembalian ---------------- -->
        <div class="col-12 col-lg-7">
            <div class="card">
                <div class="card-header">
                    <i class="fa-solid fa-rotate-left me-2 text-success"></i>Data Pengembalian
                </div>

                <div class="card-body">
                    <dl class="row small mb-3">
                        <dt class="col-5 text-muted fw-normal">Tanggal Pinjam</dt>
                        <dd class="col-7 mb-1"><?= tanggalIndo($p['tgl_pinjam']) ?></dd>

                        <dt class="col-5 text-muted fw-normal">Jatuh Tempo</dt>
                        <dd class="col-7 mb-1 fw-semibold"><?= tanggalIndo($p['tgl_harus_kembali']) ?></dd>

                        <dt class="col-5 text-muted fw-normal">Keperluan</dt>
                        <dd class="col-7 mb-0"><?= e(potong($p['keperluan'], 100)) ?></dd>
                    </dl>

                    <hr>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="tgl_kembali" class="form-label required">Tanggal Kembali</label>
                            <input type="date" class="form-control" id="tgl_kembali" name="tgl_kembali"
                                   value="<?= e($hariIni) ?>" min="<?= e($p['tgl_pinjam']) ?>" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="kondisi_alat" class="form-label required">Kondisi Alat</label>
                            <select class="form-select" id="kondisi_alat" name="kondisi_alat" required>
                                <?php foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat', 'hilang' => 'Hilang'] as $nilai => $label): ?>
                                    <option value="<?= e($nilai) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3"
                                      placeholder="Catatan kondisi alat saat dikembalikan (opsional)"></textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fa-solid fa-check me-2"></i>Proses Pengembalian
                    </button>
                    <a href="index.php?page=pengembalian&aksi=proses" class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>
            </div>
        </div>

        <!-- ---------------- Perhitungan denda ---------------- -->
        <div class="col-12 col-lg-5">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="fa-solid fa-calculator me-2 text-danger"></i>Perhitungan Denda
                </div>
                <div class="card-body">
                    <div id="papan-denda"
                         class="alert <?= $simulasi['denda'] > 0 ? 'alert-danger' : 'alert-success' ?> mb-3"
                         data-jatuh-tempo="<?= e($p['tgl_harus_kembali']) ?>"
                         data-tarif="<?= DENDA_PER_HARI ?>">

                        <div class="d-flex justify-content-between mb-2">
                            <span>Keterlambatan</span>
                            <strong class="nilai-telat"><?= (int) $simulasi['terlambat'] ?> hari</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span>Total Denda</span>
                            <strong class="nilai-denda fs-5"><?= rupiah($simulasi['denda']) ?></strong>
                        </div>
                    </div>

                    <p class="small text-muted mb-0">
                        Tarif denda <?= rupiah(DENDA_PER_HARI) ?> per hari keterlambatan.
                        Angka di atas adalah perkiraan; nilai final dihitung ulang oleh
                        sistem saat pengembalian disimpan.
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <i class="fa-solid fa-toolbox me-2 text-primary"></i>Alat yang Dikembalikan
                </div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($detailAlat as $d): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="min-width-0">
                                <div class="fw-semibold text-truncate"><?= e($d['nama_alat']) ?></div>
                                <div class="small text-muted"><code><?= e($d['kode_alat']) ?></code></div>
                            </div>
                            <span class="badge text-bg-secondary flex-shrink-0">
                                <?= (int) $d['jumlah'] ?> unit
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

    </div>
</form>
