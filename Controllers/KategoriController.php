<?php
/**
 * Kelas KategoriController
 *
 * Mengatur alur CRUD kategori alat.
 *
 * TUGAS CONTROLLER : memeriksa hak akses, memvalidasi input, memanggil
 *                    model, lalu memilih view yang ditampilkan.
 * BUKAN TUGASNYA   : menulis SQL (itu tugas Model) dan mencetak HTML
 *                    (itu tugas berkas di folder page/).
 *
 * @package PeminjamanAlat\Controllers
 */
class KategoriController extends Controller
{
    /** @var KategoriModel */
    private KategoriModel $kategoriModel;

    /**
     * Konstruktor dijalankan otomatis setiap kali controller ini dipakai.
     *
     * Pemeriksaan hak akses diletakkan di sini supaya berlaku untuk
     * SEMUA method sekaligus. Kalau ditaruh di tiap method satu per satu,
     * cukup satu yang lupa ditulis dan halaman itu bisa dibuka siapa pun.
     */
    public function __construct()
    {
        $this->wajibRole(ROLE_ADMIN);

        $this->kategoriModel = new KategoriModel();
    }

    /**
     * Menampilkan daftar seluruh kategori.
     *
     * Input  : tidak ada.
     * Proses : ambil semua kategori dari model, urut berdasarkan nama.
     * Output : halaman page/kategori/index.php.
     *
     * @return void
     */
    public function index(): void
    {
        // Key pada array ini ('judul', 'daftar') menjadi nama variabel
        // di dalam view: $judul dan $daftar.
        $this->view('kategori/index', [
            'judul'  => 'Kelola Kategori',
            'daftar' => $this->kategoriModel->all('nama_kategori ASC'),
        ]);
    }


    // =================================================================
    // Method di bawah dikerjakan pada pertemuan berikutnya.
    // =================================================================

    /**
     * Menampilkan formulir tambah kategori.
     *
     * @return void
     */
    public function tambah(): void
    {
        // TODO 7 - dikerjakan pada Pertemuan 3 (tambah data)
    }

    /**
     * Menyimpan data kategori, baik tambah maupun ubah.
     *
     * @return void
     */
    public function simpan(): void
    {
        // TODO 8 - dikerjakan pada Pertemuan 3 (tambah data)
    }

    /**
     * Menampilkan formulir ubah kategori.
     *
     * @return void
     */
    public function ubah(): void
    {
        // TODO 9 - dikerjakan pada Pertemuan 4 (ubah data)
    }

    /**
     * Menghapus kategori.
     *
     * @return void
     */
    public function hapus(): void
    {
        // TODO 10 - dikerjakan pada Pertemuan 5 (hapus data)
    }
}
