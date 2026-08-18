<?php
/**
 * Formulir tambah kategori.
 *
 * Variabel yang dikirim controller:
 *   string     $judul     judul halaman
 *   array|null $kategori  null berarti mode tambah (form kosong)
 *
 * Catatan: pada Pertemuan 4 berkas ini akan dikembangkan supaya bisa
 * dipakai untuk mengubah data juga, memakai berkas yang sama persis.
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Tambah Kategori</h1>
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
                                   value=""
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
                                   value=""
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
                                      placeholder="Penjelasan singkat isi kategori ini"></textarea>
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
