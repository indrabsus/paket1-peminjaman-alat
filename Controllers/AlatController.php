<?php
/**
 * Kelas AlatController
 *
 * Daftar alat dapat dilihat semua level pengguna (fitur "Melihat daftar
 * alat" milik peminjam), sedangkan operasi CRUD dibatasi untuk admin.
 *
 * @package PeminjamanAlat\Controllers
 */
class AlatController extends Controller
{
    private AlatModel     $alatModel;
    private KategoriModel $kategoriModel;
    private LogModel      $logModel;

    public function __construct()
    {
        $this->wajibLogin();

        $this->alatModel     = new AlatModel();
        $this->kategoriModel = new KategoriModel();
        $this->logModel      = new LogModel();
    }

    /**
     * Menampilkan daftar alat dengan pencarian, filter kategori, paginasi.
     *
     * @return void
     */
    public function index(): void
    {
        $cari       = (string) $this->get('cari');
        $idKategori = (int) $this->get('kategori', 0);
        $halaman    = max(1, (int) $this->get('hal', 1));
        $offset     = ($halaman - 1) * ITEM_PER_HALAMAN;

        // Peminjam hanya perlu melihat alat yang benar-benar bisa dipinjam.
        $hanyaTersedia = Auth::isPeminjam() && $this->get('semua') !== '1';

        $total = $this->alatModel->hitungCari($cari, $idKategori, $hanyaTersedia);

        $this->view('alat/index', [
            'judul'         => Auth::isAdmin() ? 'Kelola Alat' : 'Daftar Alat',
            'daftar'        => $this->alatModel->cari($cari, $idKategori, $hanyaTersedia, ITEM_PER_HALAMAN, $offset),
            'kategoriList'  => $this->kategoriModel->untukPilihan(),
            'cari'          => $cari,
            'idKategori'    => $idKategori,
            'hanyaTersedia' => $hanyaTersedia,
            'halaman'       => $halaman,
            'totalHal'      => (int) ceil($total / ITEM_PER_HALAMAN),
            'total'         => $total,
        ]);
    }

    /**
     * Menampilkan rincian satu alat.
     *
     * @return void
     */
    public function detail(): void
    {
        $id   = (int) $this->get('id');
        $alat = $this->alatModel->detail($id);

        if ($alat === null) {
            Flash::gagal('Alat tidak ditemukan.');
            $this->redirect('index.php?page=alat');
        }

        $this->view('alat/detail', [
            'judul' => 'Detail Alat',
            'alat'  => $alat,
        ]);
    }

    /**
     * Formulir tambah alat.
     *
     * @return void
     */
    public function tambah(): void
    {
        $this->wajibRole(ROLE_ADMIN);

        $this->view('alat/form', [
            'judul'        => 'Tambah Alat',
            'alat'         => null,
            'kategoriList' => $this->kategoriModel->untukPilihan(),
            'kodeBaru'     => $this->alatModel->kodeBerikutnya(),
        ]);
    }

    /**
     * Formulir ubah alat.
     *
     * @return void
     */
    public function ubah(): void
    {
        $this->wajibRole(ROLE_ADMIN);

        $id   = (int) $this->get('id');
        $alat = $this->alatModel->find($id);

        if ($alat === null) {
            Flash::gagal('Alat tidak ditemukan.');
            $this->redirect('index.php?page=alat');
        }

        $this->view('alat/form', [
            'judul'        => 'Ubah Alat',
            'alat'         => $alat,
            'kategoriList' => $this->kategoriModel->untukPilihan(),
            'kodeBaru'     => $alat['kode_alat'],
        ]);
    }

    /**
     * Menyimpan alat (tambah maupun ubah).
     *
     * Input  : field formulir dari $_POST.
     * Proses : validasi -> cek keunikan kode -> simpan/perbarui -> log.
     *          Saat mengubah, stok tersedia disesuaikan otomatis oleh model.
     * Output : redirect ke daftar alat dengan pesan hasil.
     *
     * @return void
     */
    public function simpan(): void
    {
        $this->wajibRole(ROLE_ADMIN);

        if (!$this->isPost()) {
            $this->redirect('index.php?page=alat');
        }

        $this->wajibCsrf('index.php?page=alat');

        $id      = (int) $this->post('id', 0);
        $ubahan  = $id > 0;
        $kembali = 'index.php?page=alat&aksi=' . ($ubahan ? "ubah&id={$id}" : 'tambah');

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

        $galat = [];

        if ($data['kode_alat'] === '') {
            $galat[] = 'Kode alat wajib diisi';
        } elseif ($this->alatModel->exists('kode_alat', $data['kode_alat'], $ubahan ? $id : null)) {
            $galat[] = 'Kode alat sudah dipakai';
        }

        if ($data['nama_alat'] === '') {
            $galat[] = 'Nama alat wajib diisi';
        }

        if ($data['id_kategori'] <= 0) {
            $galat[] = 'Kategori wajib dipilih';
        }

        if ($data['stok'] < 0) {
            $galat[] = 'Stok tidak boleh negatif';
        }

        if (!in_array($data['kondisi'], ['baik', 'rusak_ringan', 'rusak_berat'], true)) {
            $galat[] = 'Kondisi tidak valid';
        }

        if ($galat !== []) {
            Flash::gagal(implode('. ', $galat) . '.');
            $this->redirect($kembali);
        }

        try {
            if ($ubahan) {
                $this->alatModel->perbarui($id, $data);
                $this->logModel->catat('alat', 'ubah',
                    "Mengubah alat: {$data['kode_alat']} - {$data['nama_alat']}");
                Flash::sukses('Data alat berhasil diperbarui.');
            } else {
                $this->alatModel->simpanBaru($data);
                $this->logModel->catat('alat', 'tambah',
                    "Menambah alat: {$data['kode_alat']} - {$data['nama_alat']} (stok {$data['stok']})");
                Flash::sukses('Alat baru berhasil ditambahkan.');
            }
        } catch (RuntimeException $e) {
            Flash::gagal($e->getMessage());
            $this->redirect($kembali);
        }

        $this->redirect('index.php?page=alat');
    }

    /**
     * Menghapus alat bila tidak sedang terlibat peminjaman aktif.
     *
     * @return void
     */
    public function hapus(): void
    {
        $this->wajibRole(ROLE_ADMIN);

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

        if ($this->alatModel->sedangDipinjam($id)) {
            Flash::gagal('Alat tidak dapat dihapus karena sedang dipinjam atau menunggu persetujuan.');
            $this->redirect('index.php?page=alat');
        }

        try {
            $this->alatModel->delete($id);
            $this->logModel->catat('alat', 'hapus',
                "Menghapus alat: {$alat['kode_alat']} - {$alat['nama_alat']}");
            Flash::sukses('Alat berhasil dihapus.');
        } catch (Throwable $e) {
            Flash::gagal('Alat tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
        }

        $this->redirect('index.php?page=alat');
    }
}
