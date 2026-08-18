<?php
/**
 * Kelas AlatController
 *
 * Mengatur alur CRUD data alat.
 *
 * Controller ini memakai DUA model sekaligus:
 *
 *   AlatModel     - untuk data alatnya sendiri
 *   KategoriModel - untuk mengisi pilihan dropdown kategori
 *
 * Itu wajar dan bukan pelanggaran aturan. Sebuah controller boleh
 * memanggil model mana pun yang datanya ia butuhkan. Yang dilarang
 * adalah controller menulis SQL sendiri.
 *
 * @package PeminjamanAlat\Controllers
 */
class AlatController extends Controller
{
    /** @var AlatModel */
    private AlatModel $alatModel;

    /** @var KategoriModel Dipakai untuk mengisi pilihan dropdown. */
    private KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->wajibRole(ROLE_ADMIN);

        $this->alatModel     = new AlatModel();
        $this->kategoriModel = new KategoriModel();
    }

    /**
     * Menampilkan daftar seluruh alat.
     *
     * Input  : tidak ada.
     * Proses : ambil alat beserta nama kategorinya.
     * Output : halaman page/alat/index.php.
     *
     * @return void
     */
    public function index(): void
    {
        // Yang dipanggil bukan all(), melainkan semuaDenganKategori().
        // Sebabnya all() hanya mengembalikan id_kategori berupa angka,
        // sedangkan tabel perlu menampilkan nama kategorinya.
        $this->view('alat/index', [
            'judul'  => 'Kelola Alat',
            'daftar' => $this->alatModel->semuaDenganKategori(),
        ]);
    }


    // =================================================================
    // Method di bawah dikerjakan pada pertemuan berikutnya.
    // =================================================================

    /**
     * Menampilkan formulir tambah alat.
     *
     * @return void
     */
    public function tambah(): void
    {
        // TODO 23 - dikerjakan pada Pertemuan 7 (tambah data)
    }

    /**
     * Menyimpan data alat.
     *
     * @return void
     */
    public function simpan(): void
    {
        // TODO 24 - dikerjakan pada Pertemuan 7 (tambah data)
    }

    /**
     * Menampilkan formulir ubah alat.
     *
     * @return void
     */
    public function ubah(): void
    {
        // TODO 25 - dikerjakan pada Pertemuan 8 (ubah data)
    }

    /**
     * Menghapus alat.
     *
     * @return void
     */
    public function hapus(): void
    {
        // TODO 26 - dikerjakan pada Pertemuan 9 (hapus data)
    }
}
