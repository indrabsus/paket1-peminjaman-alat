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
     * Input  : tidak ada.
     * Proses : siapkan form kosong.
     * Output : halaman page/kategori/form.php.
     *
     * @return void
     */
    public function tambah(): void
    {
        // 'kategori' => null menjadi penanda bahwa ini form tambah,
        // bukan form ubah. Pada Pertemuan 4 penanda ini akan dipakai
        // view untuk memutuskan cara mengisi nilai input.
        $this->view('kategori/form', [
            'judul'    => 'Tambah Kategori',
            'kategori' => null,
        ]);
    }

    /**
     * Menyimpan kategori baru.
     *
     * Input  : kode_kategori, nama_kategori, keterangan dari $_POST.
     * Proses : periksa token keamanan, validasi isian, lalu simpan.
     * Output : redirect ke daftar kategori beserta notifikasi.
     *
     * @return void
     */
    public function simpan(): void
    {
        // Halaman ini hanya boleh dicapai lewat pengiriman form.
        if (!$this->isPost()) {
            $this->redirect('index.php?page=kategori');
        }

        // Token keamanan wajib diperiksa pada setiap POST.
        $this->wajibCsrf('index.php?page=kategori');

        $data = [
            'kode_kategori' => strtoupper((string) $this->post('kode_kategori')),
            'nama_kategori' => (string) $this->post('nama_kategori'),
            'keterangan'    => (string) $this->post('keterangan'),
        ];

        // ---------------------------------------------------------
        // Validasi
        //
        // Seluruh kesalahan dikumpulkan lebih dulu, tidak berhenti di
        // kesalahan pertama, supaya pengguna tahu semua isian yang
        // bermasalah sekaligus.
        // ---------------------------------------------------------
        $galat = [];

        if ($data['kode_kategori'] === '') {
            $galat[] = 'Kode kategori wajib diisi';
        } elseif ($this->kategoriModel->exists('kode_kategori', $data['kode_kategori'])) {
            $galat[] = 'Kode kategori sudah dipakai';
        }

        if ($data['nama_kategori'] === '') {
            $galat[] = 'Nama kategori wajib diisi';
        }

        if ($galat !== []) {
            Flash::gagal(implode('. ', $galat) . '.');
            $this->redirect('index.php?page=kategori&aksi=tambah');
        }

        // Validasi di peramban (atribut required) mudah dilewati, jadi
        // pemeriksaan di sisi server seperti di atas tetap wajib ada.

        $this->kategoriModel->create($data);

        Flash::sukses('Kategori berhasil ditambahkan.');
        $this->redirect('index.php?page=kategori');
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
