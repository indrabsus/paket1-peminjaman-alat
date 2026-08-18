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
            'kodeBaru' => $this->kategoriModel->kodeBerikutnya(),
        ]);
    }

    /**
     * Menyimpan kategori, baik tambah maupun ubah.
     *
     * Method ini menangani DUA hal sekaligus. Tidak perlu membuat
     * simpanTambah() dan simpanUbah() terpisah, karena langkahnya sama:
     * validasi lalu simpan. Pembedanya cuma satu, yaitu ada tidaknya id
     * yang dikirim formulir.
     *
     * Input  : kode_kategori, nama_kategori, keterangan, dan id (opsional).
     * Proses : periksa token keamanan, validasi isian, lalu simpan atau
     *          perbarui sesuai ada tidaknya id.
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

        // Inilah pembeda tambah dan ubah. Saat menambah, formulir tidak
        // mengirim input id sama sekali, sehingga nilainya 0.
        $id     = (int) $this->post('id', 0);
        $ubahan = $id > 0;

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
        } elseif ($this->kategoriModel->exists(
            'kode_kategori', $data['kode_kategori'], $ubahan ? $id : null
        )) {
            // Argumen ketiga mengecualikan baris yang sedang diubah.
            // Tanpa itu, data akan dianggap bentrok dengan dirinya
            // sendiri dan perubahan selalu ditolak.
            $galat[] = 'Kode kategori sudah dipakai';
        }

        if ($data['nama_kategori'] === '') {
            $galat[] = 'Nama kategori wajib diisi';
        }

        if ($galat !== []) {
            Flash::gagal(implode('. ', $galat) . '.');

            // Kembalikan ke formulir yang sesuai.
            $this->redirect('index.php?page=kategori&aksi='
                . ($ubahan ? 'ubah&id=' . $id : 'tambah'));
        }

        // Validasi di peramban (atribut required) mudah dilewati, jadi
        // pemeriksaan di sisi server seperti di atas tetap wajib ada.

        if ($ubahan) {
            $this->kategoriModel->update($id, $data);
            Flash::sukses('Kategori berhasil diperbarui.');
        } else {
            $this->kategoriModel->create($data);
            Flash::sukses('Kategori berhasil ditambahkan.');
        }

        $this->redirect('index.php?page=kategori');
    }

    /**
     * Menampilkan formulir ubah kategori.
     *
     * Input  : $_GET['id'].
     * Proses : ambil data kategori tersebut dari model.
     * Output : halaman page/kategori/form.php yang sudah terisi.
     *
     * @return void
     */
    public function ubah(): void
    {
        $id       = (int) $this->get('id');
        $kategori = $this->kategoriModel->find($id);

        // Wajib diperiksa. Tanpa ini, halaman akan galat saat ada yang
        // mengetik id sembarangan di URL.
        if ($kategori === null) {
            Flash::gagal('Kategori tidak ditemukan.');
            $this->redirect('index.php?page=kategori');
        }

        // Perhatikan: view yang dipanggil SAMA dengan view pada tambah().
        // Yang berbeda hanya isi 'kategori': berupa data, bukan null.
        $this->view('kategori/form', [
            'judul'    => 'Ubah Kategori',
            'kategori' => $kategori,
            'kodeBaru' => $kategori['kode_kategori'],
        ]);
    }

    /**
     * Menghapus kategori.
     *
     * Input  : $_POST['id'].
     * Proses : pastikan datanya ada dan tidak sedang dipakai alat,
     *          lalu hapus.
     * Output : redirect ke daftar kategori beserta notifikasi.
     *
     * @return void
     */
    public function hapus(): void
    {
        // Menghapus hanya boleh lewat POST. Tautan biasa bisa terbuka
        // tanpa sengaja dan datanya langsung hilang.
        if (!$this->isPost()) {
            $this->redirect('index.php?page=kategori');
        }

        $this->wajibCsrf('index.php?page=kategori');

        $id       = (int) $this->post('id');
        $kategori = $this->kategoriModel->find($id);

        if ($kategori === null) {
            Flash::gagal('Kategori tidak ditemukan.');
            $this->redirect('index.php?page=kategori');
        }

        // Kategori yang masih memiliki alat tidak boleh dihapus, karena
        // alatnya akan menjadi "yatim" tanpa kategori.
        //
        // Basis data sebenarnya sudah menahan lewat FOREIGN KEY dengan
        // ON DELETE RESTRICT. Tetapi tanpa pemeriksaan di sini, pengguna
        // hanya akan melihat pesan galat SQL yang membingungkan.
        if ($this->kategoriModel->dipakai($id)) {
            Flash::gagal('Kategori tidak dapat dihapus karena masih memiliki alat.');
            $this->redirect('index.php?page=kategori');
        }

        $this->kategoriModel->delete($id);

        Flash::sukses('Kategori berhasil dihapus.');
        $this->redirect('index.php?page=kategori');
    }
}
