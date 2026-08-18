<?php
/**
 * Formulir tambah dan ubah kategori.
 *
 * =====================================================================
 * LANGKAH 3b - MEMBUAT VIEW FORMULIR
 * =====================================================================
 * SATU berkas ini dipakai untuk DUA keperluan: menambah data baru dan
 * mengubah data lama. Tidak perlu membuat form_tambah.php dan
 * form_ubah.php terpisah, karena isian yang diminta sama persis.
 *
 * Variabel yang dikirim controller:
 *
 *   string     $judul     judul halaman
 *   array|null $kategori  null  -> mode TAMBAH (form kosong)
 *                         array -> mode UBAH  (form terisi data lama)
 *
 * Nilai null itulah pembeda kedua mode tersebut.
 *
 * Formulir ini mengirim data ke index.php?page=kategori&aksi=simpan,
 * yang ditangani method simpan() pada TODO 8.
 * =====================================================================
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

/* ---------------------------------------------------------------------
 * TODO 13 - Tentukan mode formulir: tambah atau ubah.
 *
 * Buat sebuah variabel penanda yang bernilai true saat mode ubah:
 *
 *   $ubahan = $kategori !== null;
 *
 * Variabel ini nanti dipakai berkali-kali di bawah: untuk menentukan
 * judul halaman, mengisi nilai input, dan memutuskan perlu tidaknya
 * input id yang tersembunyi.
 * ---------------------------------------------------------------------
 */
$ubahan = false;   // ganti baris ini sesuai TODO 13
?>

<div class="page-head">
    <div>
        <h1><?= $ubahan ? 'Ubah Kategori' : 'Tambah Kategori' ?></h1>
        <p class="subtitle">Kode kategori bersifat unik dan dipakai sebagai penanda.</p>
    </div>

    <a href="index.php?page=kategori" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-12 col-lg-7">
        <div class="card">

            <form method="post" action="index.php?page=kategori&aksi=simpan">
<?php
/* ---------------------------------------------------------------------
 * TODO 14 - Dua input tersembunyi yang wajib ada.
 *
 * a. Token keamanan. Tanpa ini, method simpan() akan menolak kiriman
 *    form dengan pesan "Token keamanan tidak valid":
 *
 *      <?= csrfField() ?>
 *
 * b. Nomor id, HANYA saat mode ubah. Inilah yang memberitahu controller
 *    bahwa data ini diubah, bukan ditambah:
 *
 *      <?php if ($ubahan): ?>
 *          <input type="hidden" name="id" value="<?= (int) $kategori['id'] ?>">
 *      <?php endif; ?>
 *
 * Ingat TODO 8: controller membedakan tambah dan ubah lewat
 * $id = (int) $this->post('id', 0). Bila input id tidak dikirim,
 * nilainya 0 dan data dianggap baru.
 * ---------------------------------------------------------------------
 */
?>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12 col-md-5">
                            <label for="kode_kategori" class="form-label required">
                                Kode Kategori
                            </label>
                            <input type="text"
                                   class="form-control text-uppercase"
                                   id="kode_kategori"
                                   name="kode_kategori"
                                   value="<?= $ubahan ? e($kategori['kode_kategori']) : '' ?>"
                                   placeholder="KTG-001"
                                   required>
                            <div class="form-text">Harus unik, tidak boleh sama dengan kategori lain.</div>
                        </div>

<?php
/* ---------------------------------------------------------------------
 * TODO 15 - Lengkapi dua isian yang tersisa.
 *
 * Input "Kode Kategori" di atas sudah jadi. Gunakan sebagai contoh,
 * lalu tiru polanya untuk dua isian berikut.
 *
 * a. Nama Kategori - satu baris teks, wajib diisi:
 *
 *      <div class="col-12 col-md-7">
 *          <label for="nama_kategori" class="form-label required">Nama Kategori</label>
 *          <input type="text" class="form-control"
 *                 id="nama_kategori" name="nama_kategori"
 *                 value="<?= $ubahan ? e($kategori['nama_kategori']) : '' ?>"
 *                 placeholder="mis. Elektronik" required>
 *      </div>
 *
 * b. Keterangan - teks panjang, boleh kosong. Gunakan textarea.
 *    PERHATIKAN: textarea tidak memakai atribut value. Isinya ditaruh
 *    di antara tag buka dan tutup, dan JANGAN diberi spasi atau baris
 *    baru karena semuanya ikut terkirim sebagai isi:
 *
 *      <div class="col-12">
 *          <label for="keterangan" class="form-label">Keterangan</label>
 *          <textarea class="form-control" id="keterangan" name="keterangan"
 *                    rows="3"><?= $ubahan ? e($kategori['keterangan']) : '' ?></textarea>
 *      </div>
 *
 * TIGA HAL YANG SELALU BERULANG DI SETIAP ISIAN:
 *
 *   1. name="..."     harus sama persis dengan nama kolom di basis data,
 *                     karena itulah yang dibaca $this->post('...')
 *   2. value="..."    diisi data lama saat mode ubah, kosong saat tambah
 *   3. e(...)         wajib, supaya tanda kutip dalam data tidak merusak
 *                     susunan HTML dan tidak bisa disusupi kode
 *
 * Kelas "required" pada label hanya memunculkan tanda bintang merah.
 * Yang benar-benar mewajibkan pengisian adalah atribut required pada
 * input, dan validasi di method simpan(). Validasi peramban saja tidak
 * cukup karena mudah dilewati.
 * ---------------------------------------------------------------------
 */
?>

                    </div>
                </div>

                <div class="card-footer bg-white d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan
                    </button>
                    <a href="index.php?page=kategori" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>

        </div>
    </div>
</div>
