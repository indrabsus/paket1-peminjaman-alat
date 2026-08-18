<?php
/**
 * Formulir tambah DAN ubah kategori.
 *
 * SATU berkas ini dipakai untuk DUA keperluan. Tidak perlu membuat
 * form_tambah.php dan form_ubah.php terpisah, karena isian yang diminta
 * sama persis. Yang berbeda hanya nilai awalnya.
 *
 * Variabel yang dikirim controller:
 *   string     $judul     judul halaman
 *   array|null $kategori  null  -> mode TAMBAH (form kosong)
 *                         array -> mode UBAH  (form terisi data lama)
 *   string     $kodeBaru  usulan kode otomatis dari model
 *
 * Nilai null itulah satu-satunya pembeda kedua mode tersebut.
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

// Penanda mode. Dipakai berkali-kali di bawah: menentukan judul,
// mengisi nilai input, dan memutuskan perlu tidaknya input id.
$ubahan = $kategori !== null;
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
                // Token keamanan. Tanpa ini, method simpan() akan menolak
                // kiriman form dengan pesan "Token keamanan tidak valid".
                ?>
                <?= csrfField() ?>

                <?php if ($ubahan): ?>
                    <?php
                    // Input id inilah yang memberitahu controller bahwa
                    // data ini DIUBAH, bukan ditambah. Saat mode tambah,
                    // input ini tidak dikirim sama sekali, sehingga
                    // $this->post('id', 0) bernilai 0 di simpan().
                    ?>
                    <input type="hidden" name="id" value="<?= (int) $kategori['id'] ?>">
                <?php endif; ?>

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
                                   value="<?= e($ubahan ? $kategori['kode_kategori'] : $kodeBaru) ?>"
                                   placeholder="KTG-001"
                                   required>
                            <div class="form-text">Harus unik, tidak boleh sama dengan kategori lain.</div>
                        </div>

                        <div class="col-12 col-md-7">
                            <label for="nama_kategori" class="form-label required">
                                Nama Kategori
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="nama_kategori"
                                   name="nama_kategori"
                                   value="<?= $ubahan ? e($kategori['nama_kategori']) : '' ?>"
                                   placeholder="mis. Elektronik"
                                   required>
                        </div>

                        <div class="col-12">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <?php
                            // Textarea tidak memakai atribut value. Isinya
                            // ditaruh di antara tag buka dan tutup, dan tidak
                            // boleh diberi spasi atau baris baru karena
                            // semuanya ikut terkirim sebagai isi.
                            ?>
                            <textarea class="form-control"
                                      id="keterangan"
                                      name="keterangan"
                                      rows="3"
                                      placeholder="Penjelasan singkat isi kategori ini"><?= $ubahan ? e($kategori['keterangan']) : '' ?></textarea>
                        </div>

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
