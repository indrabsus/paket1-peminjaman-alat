<?php
/**
 * Formulir tambah dan ubah alat.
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

<?php
/* ---------------------------------------------------------------------
 * TODO 29 - Dropdown kategori.
 *
 * Ini isian pertama yang berupa PILIHAN, bukan ketikan bebas. Sebuah
 * dropdown selalu punya dua sisi:
 *
 *   yang DILIHAT pengguna  ->  nama kategori, misalnya "Elektronik"
 *   yang DIKIRIM ke server ->  id kategori, misalnya 1
 *
 * Kolom id_kategori di basis data menyimpan angkanya, bukan namanya.
 *
 *   <div class="col-12 col-md-6">
 *       <label for="id_kategori" class="form-label required">Kategori</label>
 *       <select class="form-select" id="id_kategori" name="id_kategori" required>
 *           <option value="">-- Pilih Kategori --</option>
 *           <?php foreach ($kategoriList as $k): ?>
 *               <option value="<?= (int) $k['id'] ?>"
 *                   <?= $ubahan && (int) $alat['id_kategori'] === (int) $k['id'] ? 'selected' : '' ?>>
 *                   <?= e($k['nama_kategori']) ?>
 *               </option>
 *           <?php endforeach; ?>
 *       </select>
 *   </div>
 *
 * TIGA HAL YANG SERING TERLEWAT
 *
 * 1. Pilihan kosong di paling atas.
 *    Tanpa itu, pilihan pertama otomatis terpilih dan pengguna bisa
 *    menyimpan kategori yang sebenarnya tidak pernah ia pilih.
 *
 * 2. Atribut selected saat mode ubah.
 *    Inilah yang membuat dropdown menampilkan kategori yang sedang
 *    dipakai. Tanpa itu, membuka form ubah selalu menampilkan pilihan
 *    pertama, dan kategori alat bisa berubah diam-diam saat disimpan.
 *
 * 3. Perbandingan pakai (int) dan tanda === .
 *    Nilai dari basis data kadang berupa teks "1", bukan angka 1.
 *    Tanpa (int), perbandingan ketat === akan gagal dan tidak ada
 *    pilihan yang tertandai.
 * ---------------------------------------------------------------------
 */

/* ---------------------------------------------------------------------
 * TODO 30 - Lengkapi isian yang tersisa.
 *
 * a. Merk - teks biasa, boleh kosong. Tiru pola input nama_alat,
 *    hapus atribut required.
 *
 * b. Kondisi - dropdown dengan pilihan TETAP. Isinya tidak diambil dari
 *    basis data, melainkan ditulis langsung, karena kolom kondisi di
 *    tabel bertipe ENUM yang hanya menerima tiga nilai itu:
 *
 *      <div class="col-12 col-md-4">
 *          <label for="kondisi" class="form-label required">Kondisi</label>
 *          <select class="form-select" id="kondisi" name="kondisi" required>
 *              <?php foreach (['baik' => 'Baik',
 *                              'rusak_ringan' => 'Rusak Ringan',
 *                              'rusak_berat' => 'Rusak Berat'] as $nilai => $label): ?>
 *                  <option value="<?= e($nilai) ?>"
 *                      <?= $ubahan && $alat['kondisi'] === $nilai ? 'selected' : '' ?>>
 *                      <?= e($label) ?>
 *                  </option>
 *              <?php endforeach; ?>
 *          </select>
 *      </div>
 *
 *    Perhatikan: yang disimpan 'rusak_ringan' (sesuai isi ENUM),
 *    yang ditampilkan "Rusak Ringan" (enak dibaca).
 *
 * c. Stok - isian ANGKA. Pakai type="number" supaya papan ketik ponsel
 *    memunculkan angka dan peramban menolak huruf:
 *
 *      <div class="col-12 col-md-4">
 *          <label for="stok" class="form-label required">Stok Fisik</label>
 *          <input type="number" class="form-control" id="stok" name="stok"
 *                 min="0" value="<?= (int) ($alat['stok'] ?? 1) ?>" required>
 *      </div>
 *
 *    Atribut min="0" hanya menahan di peramban dan mudah dilewati,
 *    jadi validasi di TODO 24 tetap wajib ada.
 *
 * d. Lokasi - teks biasa, boleh kosong. Contoh isian: "Lab RPL - Rak A1".
 *
 * e. Spesifikasi - teks panjang, pakai textarea seperti keterangan pada
 *    form kategori.
 *
 * CATATAN: JANGAN membuat isian untuk stok_tersedia. Kolom itu dihitung
 * sendiri oleh model dan trigger basis data. Kalau dibuatkan isian,
 * pengguna bisa mengarang jumlah stok yang tersedia.
 * ---------------------------------------------------------------------
 */
?>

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
