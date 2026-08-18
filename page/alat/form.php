<?php
/**
 * Formulir tambah alat.
 *
 * Variabel yang dikirim controller:
 *   string     $judul         judul halaman
 *   array|null $alat          null berarti mode tambah
 *   array      $kategoriList  seluruh kategori untuk isi dropdown
 *   string     $kodeBaru      usulan kode otomatis
 *
 * Catatan: pada Pertemuan 8 berkas ini dikembangkan supaya bisa dipakai
 * untuk mengubah data juga, memakai berkas yang sama persis.
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Tambah Alat</h1>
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

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12 col-md-4">
                            <label for="kode_alat" class="form-label required">Kode Alat</label>
                            <input type="text"
                                   class="form-control text-uppercase"
                                   id="kode_alat"
                                   name="kode_alat"
                                   value="<?= e($kodeBaru) ?>"
                                   required>
                        </div>

                        <div class="col-12 col-md-8">
                            <label for="nama_alat" class="form-label required">Nama Alat</label>
                            <input type="text"
                                   class="form-control"
                                   id="nama_alat"
                                   name="nama_alat"
                                   value=""
                                   placeholder="mis. Multimeter Digital"
                                   required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="id_kategori" class="form-label required">Kategori</label>
                            <?php
                            // Dropdown selalu punya dua sisi:
                            //   yang DILIHAT pengguna  -> nama kategori
                            //   yang DIKIRIM ke server -> id kategori (angka)
                            //
                            // Pilihan kosong di paling atas wajib ada. Tanpa itu,
                            // pilihan pertama otomatis terpilih dan pengguna bisa
                            // menyimpan kategori yang tidak pernah ia pilih.
                            ?>
                            <select class="form-select" id="id_kategori" name="id_kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategoriList as $k): ?>
                                    <option value="<?= (int) $k['id'] ?>">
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
                                   value=""
                                   placeholder="mis. Sanwa">
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="kondisi" class="form-label required">Kondisi</label>
                            <?php
                            // Pilihan TETAP, tidak diambil dari basis data, karena
                            // kolom kondisi bertipe ENUM yang hanya menerima tiga
                            // nilai ini. Yang disimpan 'rusak_ringan', yang
                            // ditampilkan "Rusak Ringan".
                            ?>
                            <select class="form-select" id="kondisi" name="kondisi" required>
                                <?php foreach ([
                                    'baik'         => 'Baik',
                                    'rusak_ringan' => 'Rusak Ringan',
                                    'rusak_berat'  => 'Rusak Berat',
                                ] as $nilai => $label): ?>
                                    <option value="<?= e($nilai) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="stok" class="form-label required">Stok Fisik</label>
                            <?php
                            // type="number" membuat papan ketik ponsel memunculkan
                            // angka. Atribut min hanya menahan di peramban dan mudah
                            // dilewati, jadi validasi di controller tetap wajib.
                            ?>
                            <input type="number"
                                   class="form-control"
                                   id="stok"
                                   name="stok"
                                   min="0"
                                   value="1"
                                   required>
                            <div class="form-text">Stok tersedia diisi otomatis oleh sistem.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="lokasi" class="form-label">Lokasi Penyimpanan</label>
                            <input type="text"
                                   class="form-control"
                                   id="lokasi"
                                   name="lokasi"
                                   value=""
                                   placeholder="mis. Lab RPL - Rak A1">
                        </div>

                        <div class="col-12">
                            <label for="spesifikasi" class="form-label">Spesifikasi</label>
                            <textarea class="form-control"
                                      id="spesifikasi"
                                      name="spesifikasi"
                                      rows="2"
                                      placeholder="Rincian teknis alat"></textarea>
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
