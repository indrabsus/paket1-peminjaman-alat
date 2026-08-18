<?php
/**
 * Formulir tambah DAN ubah alat.
 *
 * SATU berkas ini dipakai untuk DUA keperluan, sama seperti pada modul
 * Kategori. Yang berbeda hanya nilai awal setiap isian.
 *
 * Variabel yang dikirim controller:
 *   string     $judul         judul halaman
 *   array|null $alat          null -> mode TAMBAH, array -> mode UBAH
 *   array      $kategoriList  seluruh kategori untuk isi dropdown
 *   string     $kodeBaru      usulan kode otomatis
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

// Penanda mode, sama seperti pada form kategori.
$ubahan = $alat !== null;
?>

<div class="page-head">
    <div>
        <h1><?= $ubahan ? 'Ubah Alat' : 'Tambah Alat' ?></h1>
        <p class="subtitle">Stok tersedia dihitung otomatis oleh sistem.</p>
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
                            <input type="text"
                                   class="form-control text-uppercase"
                                   id="kode_alat"
                                   name="kode_alat"
                                   value="<?= e($ubahan ? $alat['kode_alat'] : $kodeBaru) ?>"
                                   required>
                        </div>

                        <div class="col-12 col-md-8">
                            <label for="nama_alat" class="form-label required">Nama Alat</label>
                            <input type="text"
                                   class="form-control"
                                   id="nama_alat"
                                   name="nama_alat"
                                   value="<?= $ubahan ? e($alat['nama_alat']) : '' ?>"
                                   placeholder="mis. Multimeter Digital"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="id_kategori" class="form-label required">Kategori</label>
                            <?php
                            // Atribut selected inilah yang membuat dropdown
                            // menampilkan kategori yang sedang dipakai. Tanpa itu,
                            // form ubah selalu menampilkan pilihan pertama, dan
                            // kategori alat berubah diam-diam saat disimpan.
                            //
                            // Kedua sisi dibungkus (int) karena nilai dari basis
                            // data kadang berupa teks "1", bukan angka 1. Tanpa
                            // itu, perbandingan ketat === gagal.
                            ?>
                            <select class="form-select" id="id_kategori" name="id_kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategoriList as $k): ?>
                                    <option value="<?= (int) $k['id'] ?>"
                                        <?= $ubahan && (int) $alat['id_kategori'] === (int) $k['id'] ? 'selected' : '' ?>>
                                        <?= e($k['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="merk" class="form-label">Merk</label>
                            <input type="text"
                                   class="form-control"
                                   id="merk"
                                   name="merk"
                                   value="<?= $ubahan ? e($alat['merk']) : '' ?>"
                                   placeholder="mis. Sanwa">
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="kondisi" class="form-label required">Kondisi</label>
                            <?php
                            // Pilihan TETAP, tidak diambil dari basis data, karena
                            // kolom kondisi bertipe ENUM. Yang disimpan
                            // 'rusak_ringan', yang ditampilkan "Rusak Ringan".
                            ?>
                            <select class="form-select" id="kondisi" name="kondisi" required>
                                <?php foreach ([
                                    'baik'         => 'Baik',
                                    'rusak_ringan' => 'Rusak Ringan',
                                    'rusak_berat'  => 'Rusak Berat',
                                ] as $nilai => $label): ?>
                                    <option value="<?= e($nilai) ?>"
                                        <?= $ubahan && $alat['kondisi'] === $nilai ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="stok" class="form-label required">Stok Fisik</label>
                            <input type="number"
                                   class="form-control"
                                   id="stok"
                                   name="stok"
                                   min="0"
                                   value="<?= (int) ($alat['stok'] ?? 1) ?>"
                                   required>
                            <?php if ($ubahan): ?>
                                <?php $dipinjam = (int) $alat['stok'] - (int) $alat['stok_tersedia']; ?>
                                <div class="form-text">
                                    Sedang dipinjam: <strong><?= $dipinjam ?></strong> unit.
                                    Stok tidak boleh kurang dari angka ini.
                                </div>
                            <?php else: ?>
                                <div class="form-text">Stok tersedia diisi otomatis oleh sistem.</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="lokasi" class="form-label">Lokasi Penyimpanan</label>
                            <input type="text"
                                   class="form-control"
                                   id="lokasi"
                                   name="lokasi"
                                   value="<?= $ubahan ? e($alat['lokasi']) : '' ?>"
                                   placeholder="mis. Lab RPL - Rak A1">
                        </div>

                        <div class="col-12">
                            <label for="spesifikasi" class="form-label">Spesifikasi</label>
                            <textarea class="form-control"
                                      id="spesifikasi"
                                      name="spesifikasi"
                                      rows="2"
                                      placeholder="Rincian teknis alat"><?= $ubahan ? e($alat['spesifikasi']) : '' ?></textarea>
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
