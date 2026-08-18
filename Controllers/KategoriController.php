<?php
/**
 * Kelas KategoriController
 *
 * Mengatur alur CRUD kategori alat.
 *
 * =====================================================================
 * LANGKAH 2 - MEMBUAT CONTROLLER
 * =====================================================================
 * Kerjakan setelah KategoriModel selesai.
 *
 * TUGAS CONTROLLER : memeriksa hak akses, memvalidasi input, memanggil
 *                    model, lalu memilih view yang ditampilkan.
 * BUKAN TUGASNYA   : menulis SQL (itu tugas Model) dan mencetak HTML
 *                    (itu tugas berkas di folder page/).
 *
 * Fungsi yang sudah tersedia dari kelas induk Controller:
 *
 *   $this->view('kategori/index', ['judul' => '...'])   tampilkan view
 *   $this->redirect('index.php?page=kategori')          pindah halaman
 *   $this->post('nama_field')                           ambil data $_POST
 *   $this->get('id')                                    ambil data $_GET
 *   $this->isPost()                                     cek apakah kiriman form
 *   $this->wajibLogin()                                 wajib sudah login
 *   $this->wajibRole(ROLE_ADMIN)                        wajib role tertentu
 *   $this->wajibCsrf('url_kembali')                     periksa token keamanan
 *
 * Untuk menampilkan notifikasi:
 *
 *   Flash::sukses('Data berhasil disimpan.');
 *   Flash::gagal('Nama kategori wajib diisi.');
 *
 * KERJAKAN BERURUTAN: index() dulu (menampilkan data), baru tambah dan
 * simpan, lalu ubah, terakhir hapus. Anda harus bisa melihat daftar
 * datanya lebih dulu untuk membuktikan bahwa "tambah" benar-benar jalan.
 * =====================================================================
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
        // -------------------------------------------------------------
        // TODO 5 - Batasi akses hanya untuk admin, lalu siapkan model.
        //
        // Petunjuk:
        //   $this->wajibRole(ROLE_ADMIN);
        //   $this->kategoriModel = new KategoriModel();
        // -------------------------------------------------------------
    }

    /**
     * Menampilkan daftar seluruh kategori.
     *
     * Input  : tidak ada.
     * Proses : ambil semua kategori dari model.
     * Output : halaman page/kategori/index.php.
     *
     * @return void
     */
    public function index(): void
    {
        // -------------------------------------------------------------
        // TODO 6 - Ambil data lalu tampilkan.
        //
        // Petunjuk:
        //   $this->view('kategori/index', [
        //       'judul'  => 'Kelola Kategori',
        //       'daftar' => $this->kategoriModel->all('nama_kategori ASC'),
        //   ]);
        //
        // Nama key pada array ('judul', 'daftar') akan menjadi nama
        // variabel di dalam view: $judul dan $daftar.
        // -------------------------------------------------------------
    }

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
        // -------------------------------------------------------------
        // TODO 7 - Tampilkan form kosong.
        //
        // Petunjuk: kirim 'kategori' => null sebagai penanda bahwa ini
        // form tambah, bukan form ubah. View memakai penanda ini untuk
        // menentukan judul dan mengisi nilai input.
        // -------------------------------------------------------------
    }

    /**
     * Menyimpan data kategori, baik tambah maupun ubah.
     *
     * Input  : seluruh field dari $_POST.
     * Proses : periksa token keamanan, validasi isian, lalu simpan.
     * Output : redirect ke daftar kategori beserta notifikasi.
     *
     * @return void
     */
    public function simpan(): void
    {
        // -------------------------------------------------------------
        // TODO 8 - Simpan data.
        //
        // Satu method ini menangani TAMBAH dan UBAH sekaligus. Tidak
        // perlu membuat simpanTambah() dan simpanUbah() terpisah.
        // Pembedanya cuma satu: ada tidaknya id yang dikirim form.
        //
        // Urutan pengerjaan:
        //
        // a. Tolak bila bukan kiriman form
        //      if (!$this->isPost()) {
        //          $this->redirect('index.php?page=kategori');
        //      }
        //
        // b. Periksa token keamanan (WAJIB, salin apa adanya)
        //      $this->wajibCsrf('index.php?page=kategori');
        //
        // c. Tentukan ini tambah atau ubah
        //      $id     = (int) $this->post('id', 0);
        //      $ubahan = $id > 0;
        //
        // d. Kumpulkan isian form ke dalam array
        //      $data = [
        //          'kode_kategori' => $this->post('kode_kategori'),
        //          'nama_kategori' => $this->post('nama_kategori'),
        //          'keterangan'    => $this->post('keterangan'),
        //      ];
        //
        // e. Validasi. Kumpulkan semua kesalahan lebih dulu, jangan
        //    berhenti di kesalahan pertama, supaya pengguna tahu seluruh
        //    isian yang bermasalah sekaligus.
        //
        //      $galat = [];
        //      if ($data['nama_kategori'] === '') {
        //          $galat[] = 'Nama kategori wajib diisi';
        //      }
        //
        //    Periksa juga agar kode tidak kembar. Saat mengubah data,
        //    baris yang sedang diubah harus dikecualikan lewat argumen
        //    ketiga, kalau tidak datanya akan dianggap bentrok dengan
        //    dirinya sendiri:
        //
        //      $this->kategoriModel->exists(
        //          'kode_kategori', $data['kode_kategori'], $ubahan ? $id : null
        //      )
        //
        // f. Bila $galat tidak kosong, tampilkan Flash::gagal() lalu
        //    redirect kembali ke form.
        //
        // g. Bila lolos, simpan sesuai jenisnya:
        //      $ubahan ? $this->kategoriModel->update($id, $data)
        //              : $this->kategoriModel->create($data);
        //
        // h. Flash::sukses(...) lalu redirect ke daftar kategori.
        // -------------------------------------------------------------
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
        // -------------------------------------------------------------
        // TODO 9 - Ambil data lalu tampilkan di form yang SAMA.
        //
        // Petunjuk:
        //   $id       = (int) $this->get('id');
        //   $kategori = $this->kategoriModel->find($id);
        //
        // Jangan lupa: bila $kategori bernilai null (id tidak ada di
        // basis data), tampilkan Flash::gagal() lalu redirect kembali ke
        // daftar. Tanpa pemeriksaan ini, halaman akan galat saat
        // seseorang mengetik id sembarangan di URL.
        // -------------------------------------------------------------
    }

    /**
     * Menghapus kategori.
     *
     * Input  : $_POST['id'].
     * Proses : pastikan kategori tidak sedang dipakai alat, lalu hapus.
     * Output : redirect ke daftar kategori beserta notifikasi.
     *
     * @return void
     */
    public function hapus(): void
    {
        // -------------------------------------------------------------
        // TODO 10 - Hapus data.
        //
        // Menghapus memakai POST, bukan link biasa. Alasannya: link bisa
        // terbuka tanpa sengaja (misalnya dibuka perayap web atau
        // ter-klik dua kali), sedangkan POST memerlukan pengiriman form.
        //
        // Urutan pengerjaan:
        //   a. if (!$this->isPost()) { redirect ke daftar }
        //   b. $this->wajibCsrf('index.php?page=kategori');
        //   c. $id = (int) $this->post('id');
        //   d. Pastikan datanya ada: $this->kategoriModel->find($id)
        //   e. Pastikan tidak sedang dipakai:
        //
        //        if ($this->kategoriModel->dipakai($id)) {
        //            Flash::gagal('Kategori masih memiliki alat.');
        //            $this->redirect('index.php?page=kategori');
        //        }
        //
        //   f. $this->kategoriModel->delete($id);
        //   g. Flash::sukses(...) lalu redirect.
        //
        // Catatan: langkah (e) memerlukan TODO 3 di KategoriModel.
        // -------------------------------------------------------------
    }
}
