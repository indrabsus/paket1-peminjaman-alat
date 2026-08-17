<?php
/**
 * Kelas KategoriController
 *
 * CRUD kategori alat. Hanya dapat diakses oleh admin.
 *
 * @package PeminjamanAlat\Controllers
 */
class KategoriController extends Controller
{
    private KategoriModel $kategoriModel;
    private LogModel      $logModel;

    public function __construct()
    {
        $this->wajibRole(ROLE_ADMIN);

        $this->kategoriModel = new KategoriModel();
        $this->logModel      = new LogModel();
    }

    /**
     * Menampilkan daftar kategori.
     *
     * @return void
     */
    public function index(): void
    {
        $cari    = (string) $this->get('cari');
        $halaman = max(1, (int) $this->get('hal', 1));
        $offset  = ($halaman - 1) * ITEM_PER_HALAMAN;

        $total = $this->kategoriModel->hitungCari($cari);

        $this->view('kategori/index', [
            'judul'    => 'Kelola Kategori',
            'daftar'   => $this->kategoriModel->cari($cari, ITEM_PER_HALAMAN, $offset),
            'cari'     => $cari,
            'halaman'  => $halaman,
            'totalHal' => (int) ceil($total / ITEM_PER_HALAMAN),
            'total'    => $total,
        ]);
    }

    /**
     * Formulir tambah kategori.
     *
     * @return void
     */
    public function tambah(): void
    {
        $this->view('kategori/form', [
            'judul'    => 'Tambah Kategori',
            'kategori' => null,
            'kodeBaru' => $this->kategoriModel->kodeBerikutnya(),
        ]);
    }

    /**
     * Formulir ubah kategori.
     *
     * @return void
     */
    public function ubah(): void
    {
        $id       = (int) $this->get('id');
        $kategori = $this->kategoriModel->find($id);

        if ($kategori === null) {
            Flash::gagal('Kategori tidak ditemukan.');
            $this->redirect('index.php?page=kategori');
        }

        $this->view('kategori/form', [
            'judul'    => 'Ubah Kategori',
            'kategori' => $kategori,
            'kodeBaru' => $kategori['kode_kategori'],
        ]);
    }

    /**
     * Menyimpan kategori (tambah maupun ubah).
     *
     * @return void
     */
    public function simpan(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?page=kategori');
        }

        $this->wajibCsrf('index.php?page=kategori');

        $id      = (int) $this->post('id', 0);
        $ubahan  = $id > 0;
        $kembali = 'index.php?page=kategori&aksi=' . ($ubahan ? "ubah&id={$id}" : 'tambah');

        $data = [
            'kode_kategori' => strtoupper((string) $this->post('kode_kategori')),
            'nama_kategori' => (string) $this->post('nama_kategori'),
            'keterangan'    => (string) $this->post('keterangan'),
        ];

        $galat = [];

        if ($data['kode_kategori'] === '') {
            $galat[] = 'Kode kategori wajib diisi';
        } elseif ($this->kategoriModel->exists('kode_kategori', $data['kode_kategori'], $ubahan ? $id : null)) {
            $galat[] = 'Kode kategori sudah dipakai';
        }

        if ($data['nama_kategori'] === '') {
            $galat[] = 'Nama kategori wajib diisi';
        }

        if ($galat !== []) {
            Flash::gagal(implode('. ', $galat) . '.');
            $this->redirect($kembali);
        }

        if ($ubahan) {
            $this->kategoriModel->update($id, $data);
            $this->logModel->catat('kategori', 'ubah',
                "Mengubah kategori: {$data['nama_kategori']}");
            Flash::sukses('Kategori berhasil diperbarui.');
        } else {
            $this->kategoriModel->create($data);
            $this->logModel->catat('kategori', 'tambah',
                "Menambah kategori: {$data['nama_kategori']}");
            Flash::sukses('Kategori berhasil ditambahkan.');
        }

        $this->redirect('index.php?page=kategori');
    }

    /**
     * Menghapus kategori bila tidak sedang dipakai alat manapun.
     *
     * @return void
     */
    public function hapus(): void
    {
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

        if ($this->kategoriModel->dipakai($id)) {
            Flash::gagal('Kategori tidak dapat dihapus karena masih memiliki alat.');
            $this->redirect('index.php?page=kategori');
        }

        $this->kategoriModel->delete($id);
        $this->logModel->catat('kategori', 'hapus',
            "Menghapus kategori: {$kategori['nama_kategori']}");

        Flash::sukses('Kategori berhasil dihapus.');
        $this->redirect('index.php?page=kategori');
    }
}
