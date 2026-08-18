<?php
/**
 * Kelas AlatController
 *
 * Mengatur alur CRUD data alat.
 *
 * =====================================================================
 * BEDANYA DENGAN KategoriController
 * =====================================================================
 * Controller ini memakai DUA model sekaligus:
 *
 *   AlatModel     - untuk data alatnya sendiri
 *   KategoriModel - untuk mengisi pilihan dropdown kategori
 *
 * Itu wajar dan bukan pelanggaran aturan. Sebuah controller boleh
 * memanggil model mana pun yang datanya ia butuhkan. Yang dilarang
 * adalah controller menulis SQL sendiri.
 * =====================================================================
 *
 * @package PeminjamanAlat\Controllers
 */
class AlatController extends Controller
{
    /** @var AlatModel */
    private AlatModel $alatModel;

    /** @var KategoriModel Dipakai untuk mengisi pilihan dropdown. */
    private KategoriModel $kategoriModel;

    /**
     * Konstruktor dijalankan otomatis setiap kali controller ini dipakai.
     */
    public function __construct()
    {
        // -------------------------------------------------------------
        // TODO 21 - Batasi akses, lalu siapkan KEDUA model.
        //
        // Petunjuk:
        //   $this->wajibRole(ROLE_ADMIN);
        //   $this->alatModel     = new AlatModel();
        //   $this->kategoriModel = new KategoriModel();
        // -------------------------------------------------------------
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
        // -------------------------------------------------------------
        // TODO 22 - Ambil data lalu tampilkan.
        //
        // Perhatikan: yang dipanggil BUKAN all(), melainkan
        // semuaDenganKategori(). Sebabnya all() hanya mengembalikan
        // id_kategori berupa angka, sedangkan tabel perlu menampilkan
        // nama kategorinya.
        //
        //   $this->view('alat/index', [
        //       'judul'  => 'Kelola Alat',
        //       'daftar' => $this->alatModel->semuaDenganKategori(),
        //   ]);
        // -------------------------------------------------------------
    }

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
        // -------------------------------------------------------------
        // TODO 23 - Tampilkan form kosong.
        //
        // Bedanya dengan Kategori: form ini butuh DAFTAR KATEGORI untuk
        // mengisi pilihan dropdown. Tanpa itu, dropdown-nya kosong dan
        // alat tidak bisa disimpan.
        //
        //   $this->view('alat/form', [
        //       'judul'        => 'Tambah Alat',
        //       'alat'         => null,
        //       'kategoriList' => $this->kategoriModel->all('nama_kategori ASC'),
        //       'kodeBaru'     => $this->alatModel->kodeBerikutnya(),
        //   ]);
        // -------------------------------------------------------------
    }

    /**
     * Menyimpan data alat, baik tambah maupun ubah.
     *
     * Input  : seluruh field dari $_POST.
     * Proses : periksa token keamanan, validasi isian, lalu simpan.
     * Output : redirect ke daftar alat beserta notifikasi.
     *
     * @return void
     */
    public function simpan(): void
    {
        // -------------------------------------------------------------
        // TODO 24 - Simpan data.
        //
        // Kerangkanya sama persis dengan simpan() pada KategoriController.
        // Silakan buka berkas itu sebagai acuan, lalu perhatikan EMPAT
        // perbedaan berikut.
        //
        // ---------------------------------------------------------
        // BEDA 1 - ada isian berupa angka
        // ---------------------------------------------------------
        // Bungkus dengan (int) supaya tipenya benar-benar angka:
        //
        //   $data = [
        //       'kode_alat'   => strtoupper((string) $this->post('kode_alat')),
        //       'nama_alat'   => (string) $this->post('nama_alat'),
        //       'id_kategori' => (int) $this->post('id_kategori', 0),
        //       'merk'        => (string) $this->post('merk'),
        //       'spesifikasi' => (string) $this->post('spesifikasi'),
        //       'kondisi'     => (string) $this->post('kondisi', 'baik'),
        //       'stok'        => (int) $this->post('stok', 0),
        //       'lokasi'      => (string) $this->post('lokasi'),
        //   ];
        //
        // ---------------------------------------------------------
        // BEDA 2 - validasi angka dan pilihan
        // ---------------------------------------------------------
        //   if ($data['id_kategori'] <= 0) {
        //       $galat[] = 'Kategori wajib dipilih';
        //   }
        //   if ($data['stok'] < 0) {
        //       $galat[] = 'Stok tidak boleh negatif';
        //   }
        //
        // Kolom kondisi hanya menerima tiga nilai tertentu. Nilai dari
        // dropdown WAJIB diperiksa ulang di sini, karena isi dropdown
        // mudah diubah lewat developer tools:
        //
        //   if (!in_array($data['kondisi'], ['baik', 'rusak_ringan', 'rusak_berat'], true)) {
        //       $galat[] = 'Kondisi tidak valid';
        //   }
        //
        // Angka true di argumen ketiga in_array() berarti perbandingan
        // ketat, ikut memeriksa tipe datanya. Biasakan selalu memakainya.
        //
        // ---------------------------------------------------------
        // BEDA 3 - menyimpan pakai method yang berbeda
        // ---------------------------------------------------------
        // Saat MENAMBAH, cukup create(). Kolom stok_tersedia tidak perlu
        // diisi karena trigger basis data yang mengurusnya.
        //
        // Saat MENGUBAH, panggil perbarui() milik AlatModel, bukan
        // update() bawaan, supaya stok_tersedia ikut dihitung ulang.
        //
        // ---------------------------------------------------------
        // BEDA 4 - menangkap kesalahan dari model
        // ---------------------------------------------------------
        // perbarui() bisa melempar RuntimeException bila stok baru lebih
        // kecil dari jumlah yang sedang dipinjam. Tangkap dan tampilkan
        // sebagai pesan biasa, jangan dibiarkan menjadi halaman galat:
        //
        //   try {
        //       if ($ubahan) {
        //           $this->alatModel->perbarui($id, $data);
        //           Flash::sukses('Data alat berhasil diperbarui.');
        //       } else {
        //           $this->alatModel->create($data);
        //           Flash::sukses('Alat baru berhasil ditambahkan.');
        //       }
        //   } catch (RuntimeException $e) {
        //       Flash::gagal($e->getMessage());
        //       $this->redirect('index.php?page=alat&aksi=ubah&id=' . $id);
        //   }
        // -------------------------------------------------------------
    }

    /**
     * Menampilkan formulir ubah alat.
     *
     * Input  : $_GET['id'].
     * Proses : ambil data alat beserta daftar kategori.
     * Output : halaman page/alat/form.php yang sudah terisi.
     *
     * @return void
     */
    public function ubah(): void
    {
        // -------------------------------------------------------------
        // TODO 25 - Ambil data lalu tampilkan di form yang SAMA.
        //
        // Sama seperti ubah() pada KategoriController, tetapi jangan lupa
        // ikut mengirim 'kategoriList' seperti pada TODO 23. Kalau lupa,
        // dropdown-nya kosong dan form ubah tidak bisa disimpan.
        //
        // Gunakan find(), bukan semuaDenganKategori(), karena yang
        // dibutuhkan formulir adalah id_kategori-nya untuk menandai
        // pilihan mana yang sedang terpilih.
        // -------------------------------------------------------------
    }

    /**
     * Menghapus alat.
     *
     * Input  : $_POST['id'].
     * Proses : pastikan alat tidak sedang dipinjam, lalu hapus.
     * Output : redirect ke daftar alat beserta notifikasi.
     *
     * @return void
     */
    public function hapus(): void
    {
        // -------------------------------------------------------------
        // TODO 26 - Hapus data.
        //
        // Sama seperti hapus() pada KategoriController. Pengamannya juga
        // sama, hanya nama methodnya berbeda:
        //
        //   if ($this->alatModel->sedangDipinjam($id)) {
        //       Flash::gagal('Alat sedang dipinjam, tidak dapat dihapus.');
        //       $this->redirect('index.php?page=alat');
        //   }
        //
        // Alat yang punya RIWAYAT peminjaman (sudah selesai) juga tidak
        // bisa dihapus, karena ditahan foreign key di basis data. Untuk
        // kasus itu, bungkus delete() dengan try/catch lalu tampilkan
        // pesan yang mudah dipahami pengguna.
        // -------------------------------------------------------------
    }
}
