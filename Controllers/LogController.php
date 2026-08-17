<?php
/**
 * Kelas LogController
 *
 * Menampilkan jejak aktifitas pengguna. Fitur khusus admin.
 *
 * @package PeminjamanAlat\Controllers
 */
class LogController extends Controller
{
    private LogModel  $logModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->wajibRole(ROLE_ADMIN);

        $this->logModel  = new LogModel();
        $this->userModel = new UserModel();
    }

    /**
     * Daftar log dengan filter modul, aksi, user, dan rentang tanggal.
     *
     * @return void
     */
    public function index(): void
    {
        $halaman = max(1, (int) $this->get('hal', 1));
        $perHal  = 20;
        $offset  = ($halaman - 1) * $perHal;

        $filter = [
            'modul'   => (string) $this->get('modul'),
            'aksi'    => (string) $this->get('aksi'),
            'id_user' => (int) $this->get('user', 0),
            'cari'    => (string) $this->get('cari'),
            'dari'    => (string) $this->get('dari'),
            'sampai'  => (string) $this->get('sampai'),
        ];

        $total = $this->logModel->hitungCari($filter);

        $this->view('log/index', [
            'judul'      => 'Log Aktifitas',
            'daftar'     => $this->logModel->cari($filter, $perHal, $offset),
            'modulList'  => $this->logModel->daftarModul(),
            'userList'   => $this->userModel->all('nama ASC'),
            'filter'     => $filter,
            'halaman'    => $halaman,
            'totalHal'   => (int) ceil($total / $perHal),
            'total'      => $total,
        ]);
    }

    /**
     * Menghapus log lama.
     *
     * @return void
     */
    public function bersihkan(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?page=log');
        }

        $this->wajibCsrf('index.php?page=log');

        $hari    = max(1, (int) $this->post('hari', 90));
        $terhapus = $this->logModel->bersihkan($hari);

        $this->logModel->catat('log', 'bersihkan',
            "Menghapus {$terhapus} baris log yang lebih tua dari {$hari} hari");

        Flash::sukses("{$terhapus} baris log berhasil dihapus.");
        $this->redirect('index.php?page=log');
    }
}
