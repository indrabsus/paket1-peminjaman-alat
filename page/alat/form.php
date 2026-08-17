<?php
/**
 * Formulir tambah/ubah alat (khusus admin).
 *
 * Variabel dari controller: array|null $alat; array $kategoriList; string $kodeBaru
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$ubahan   = $alat !== null;
$dipinjam = $ubahan ? (int) $alat['stok'] - (int) $alat['stok_tersedia'] : 0;
?>

<div class="page-head">
    <div>
        <h1><?= $ubahan ? 'Ubah Alat' : 'Tambah Alat' ?></h1>
        <p class="subtitle">
            <?= $ubahan
                ? 'Stok tersedia disesuaikan otomatis mengikuti perubahan stok fisik.'
                : 'Stok tersedia akan disamakan dengan stok fisik saat disimpan.' ?>
        </p>
    </div>
    <a href="index.php?page=alat" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-12 col-xl-9">
        <div class="card">
            <form method="post" action="index.php?page=alat&aksi=simpan">
                <?= csrfField() ?>
                <?php if ($ubahan): ?>
                    <input type="hidden" name="id" value="<?= (int) $alat['id'] ?>">
                <?php endif; ?>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12 col-md-4">
                            <label for="kode_alat" class="form-label required">Kode Alat</label>
                            <input type="text" class="form-control text-uppercase"
                                   id="kode_alat" name="kode_alat"
                                   value="<?= e($alat['kode_alat'] ?? $kodeBaru) ?>" required>
                        </div>

                        <div class="col-12 col-md-8">
                            <label for="nama_alat" class="form-label required">Nama Alat</label>
                            <input type="text" class="form-control" id="nama_alat" name="nama_alat"
                                   value="<?= e($alat['nama_alat'] ?? '') ?>" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="id_kategori" class="form-label required">Kategori</label>
                            <select class="form-select" id="id_kategori" name="id_kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategoriList as $k): ?>
                                    <option value="<?= (int) $k['id'] ?>"
                                        <?= (int) ($alat['id_kategori'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>>
                                        <?= e($k['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="merk" class="form-label">Merk</label>
                            <input type="text" class="form-control" id="merk" name="merk"
                                   value="<?= e($alat['merk'] ?? '') ?>">
                        </div>

                        <div class="col-12">
                            <label for="spesifikasi" class="form-label">Spesifikasi</label>
                            <textarea class="form-control" id="spesifikasi" name="spesifikasi"
                                      rows="2"><?= e($alat['spesifikasi'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="kondisi" class="form-label required">Kondisi</label>
                            <select class="form-select" id="kondisi" name="kondisi" required>
                                <?php foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $nilai => $label): ?>
                                    <option value="<?= e($nilai) ?>"
                                        <?= ($alat['kondisi'] ?? 'baik') === $nilai ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="stok" class="form-label required">Stok Fisik</label>
                            <input type="number" class="form-control" id="stok" name="stok"
                                   min="<?= $dipinjam ?>" value="<?= (int) ($alat['stok'] ?? 1) ?>" required>
                            <?php if ($ubahan): ?>
                                <div class="form-text">
                                    Sedang dipinjam: <strong><?= $dipinjam ?></strong> unit.
                                    Stok tidak boleh kurang dari angka ini.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="lokasi" class="form-label">Lokasi Penyimpanan</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi"
                                   value="<?= e($alat['lokasi'] ?? '') ?>"
                                   placeholder="mis. Lab RPL - Rak A1">
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-white d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan
                    </button>
                    <a href="index.php?page=alat" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
