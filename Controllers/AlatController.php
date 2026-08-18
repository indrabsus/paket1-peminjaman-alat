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
     * Menyimpan data alat, baik tambah maupun ubah.
     *
     * Input  : seluruh field dari $_POST.
     * Proses : periksa token keamanan, validasi isian, lalu simpan atau
     *          perbarui sesuai ada tidaknya id.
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

        // Pembeda tambah dan ubah, sama seperti pada modul Kategori.
        $id     = (int) $this->post('id', 0);
        $ubahan = $id > 0;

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
        } elseif ($this->alatModel->exists(
            'kode_alat', $data['kode_alat'], $ubahan ? $id : null
        )) {
            // Argumen ketiga mengecualikan baris yang sedang diubah.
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

        $kembali = 'index.php?page=alat&aksi='
                 . ($ubahan ? 'ubah&id=' . $id : 'tambah');

        if ($galat !== []) {
            Flash::gagal(implode('. ', $galat) . '.');
            $this->redirect($kembali);
        }

        // perbarui() bisa melempar RuntimeException bila stok baru lebih
        // kecil dari jumlah yang sedang dipinjam. Tangkap di sini supaya
        // pengguna menerima pesan biasa, bukan halaman galat PHP.
        try {
            if ($ubahan) {
                // Dipanggil perbarui(), bukan update() bawaan, supaya
                // stok_tersedia ikut dihitung ulang.
                $this->alatModel->perbarui($id, $data);
                Flash::sukses('Data alat berhasil diperbarui.');
            } else {
                // Saat menambah, stok_tersedia diurus trigger basis data.
                $this->alatModel->create($data);
                Flash::sukses('Alat baru berhasil ditambahkan.');
            }
        } catch (RuntimeException $e) {
            Flash::gagal($e->getMessage());
            $this->redirect($kembali);
        }

        $this->redirect('index.php?page=alat');
    }

    /**
     * Menampilkan formulir ubah alat.
     *
     * Input  : $_GET['id'].
     * Proses : ambil data alat beserta daftar kategori untuk dropdown.
     * Output : halaman page/alat/form.php yang sudah terisi.
     *
     * @return void
     */
    public function ubah(): void
    {
        $id = (int) $this->get('id');

        // Dipakai find(), bukan semuaDenganKategori(), karena yang
        // dibutuhkan formulir adalah id_kategori-nya untuk menandai
        // pilihan mana yang sedang terpilih di dropdown.
        $alat = $this->alatModel->find($id);

        if ($alat === null) {
            Flash::gagal('Alat tidak ditemukan.');
            $this->redirect('index.php?page=alat');
        }

        // Jangan lupa kategoriList. Kalau lupa, dropdown-nya kosong dan
        // form ubah tidak bisa disimpan.
        $this->view('alat/form', [
            'judul'        => 'Ubah Alat',
            'alat'         => $alat,
            'kategoriList' => $this->kategoriModel->all('nama_kategori ASC'),
            'kodeBaru'     => $alat['kode_alat'],
        ]);
    }

    /**
     * Menghapus alat.
     *
     * Input  : $_POST['id'].
     * Proses : pastikan alat ada dan tidak sedang dipinjam, lalu hapus.
     * Output : redirect ke daftar alat beserta notifikasi.
     *
     * @return void
     */
    public function hapus(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?page=alat');
        }

        $this->wajibCsrf('index.php?page=alat');

        $id   = (int) $this->post('id');
        $alat = $this->alatModel->find($id);

        if ($alat === null) {
            Flash::gagal('Alat tidak ditemukan.');
            $this->redirect('index.php?page=alat');
        }

        // Lapis 1: alat yang sedang dipinjam tidak boleh hilang dari
        // sistem, karena peminjamnya masih memegang barangnya.
        if ($this->alatModel->sedangDipinjam($id)) {
            Flash::gagal('Alat sedang dipinjam atau menunggu persetujuan, tidak dapat dihapus.');
            $this->redirect('index.php?page=alat');
        }

        // Lapis 2: alat yang pernah dipinjam lalu selesai tetap ditahan
        // oleh foreign key di basis data, supaya riwayat peminjamannya
        // tidak rusak. Tanpa try/catch, pengguna hanya melihat galat SQL.
        try {
            $this->alatModel->delete($id);
            Flash::sukses('Alat berhasil dihapus.');
        } catch (Throwable $e) {
            Flash::gagal('Alat tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
        }

        $this->redirect('index.php?page=alat');
    }
}
