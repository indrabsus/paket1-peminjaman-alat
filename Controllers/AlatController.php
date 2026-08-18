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
     * Input  : tidak ada.
     * Proses : siapkan form kosong beserta daftar kategori untuk dropdown.
     * Output : halaman page/alat/form.php.
     *
     * @return void
     */
    public function tambah(): void
    {
        // Bedanya dengan Kategori: form ini butuh DAFTAR KATEGORI untuk
        // mengisi pilihan dropdown. Tanpa itu dropdown-nya kosong dan
        // alat tidak bisa disimpan.
        $this->view('alat/form', [
            'judul'        => 'Tambah Alat',
            'alat'         => null,
            'kategoriList' => $this->kategoriModel->all('nama_kategori ASC'),
            'kodeBaru'     => $this->alatModel->kodeBerikutnya(),
        ]);
    }

    /**
     * Menyimpan alat baru.
     *
     * Input  : seluruh field dari $_POST.
     * Proses : periksa token keamanan, validasi isian, lalu simpan.
     * Output : redirect ke daftar alat beserta notifikasi.
     *
     * @return void
     */
    public function simpan(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?page=alat');
        }

        $this->wajibCsrf('index.php?page=alat');

        // Isian berupa angka dibungkus (int) supaya tipenya benar-benar
        // angka, bukan teks yang kebetulan berisi angka.
        $data = [
            'kode_alat'   => strtoupper((string) $this->post('kode_alat')),
            'nama_alat'   => (string) $this->post('nama_alat'),
            'id_kategori' => (int) $this->post('id_kategori', 0),
            'merk'        => (string) $this->post('merk'),
            'spesifikasi' => (string) $this->post('spesifikasi'),
            'kondisi'     => (string) $this->post('kondisi', 'baik'),
            'stok'        => (int) $this->post('stok', 0),
            'lokasi'      => (string) $this->post('lokasi'),
        ];

        // ---------------------------------------------------------
        // Validasi
        // ---------------------------------------------------------
        $galat = [];

        if ($data['kode_alat'] === '') {
            $galat[] = 'Kode alat wajib diisi';
        } elseif ($this->alatModel->exists('kode_alat', $data['kode_alat'])) {
            $galat[] = 'Kode alat sudah dipakai';
        }

        if ($data['nama_alat'] === '') {
            $galat[] = 'Nama alat wajib diisi';
        }

        // Pengguna bisa saja melewati dropdown, jadi wajib diperiksa.
        if ($data['id_kategori'] <= 0) {
            $galat[] = 'Kategori wajib dipilih';
        }

        if ($data['stok'] < 0) {
            $galat[] = 'Stok tidak boleh negatif';
        }

        // Isi dropdown mudah diubah lewat developer tools, jadi nilainya
        // WAJIB diperiksa ulang di sini. Argumen true berarti perbandingan
        // ketat, ikut memeriksa tipe datanya.
        if (!in_array($data['kondisi'], ['baik', 'rusak_ringan', 'rusak_berat'], true)) {
            $galat[] = 'Kondisi tidak valid';
        }

        if ($galat !== []) {
            Flash::gagal(implode('. ', $galat) . '.');
            $this->redirect('index.php?page=alat&aksi=tambah');
        }

        // Kolom stok_tersedia sengaja tidak diisi. Trigger
        // trg_alat_before_insert di basis data yang menyamakannya
        // dengan stok.
        $this->alatModel->create($data);

        Flash::sukses('Alat baru berhasil ditambahkan.');
        $this->redirect('index.php?page=alat');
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
