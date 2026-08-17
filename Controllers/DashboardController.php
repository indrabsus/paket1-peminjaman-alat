<?php
/**
 * Kelas DashboardController
 *
 * Menampilkan ringkasan yang berbeda untuk tiap level pengguna.
 *
 * @package PeminjamanAlat\Controllers
 */
class DashboardController extends Controller
{
    private PeminjamanModel $peminjamanModel;
    private AlatModel       $alatModel;
    private UserModel       $userModel;
    private LogModel        $logModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->alatModel       = new AlatModel();
        $this->userModel       = new UserModel();
        $this->logModel        = new LogModel();
    }

    /**
     * Merender dashboard sesuai role pengguna aktif.
     *
     * @return void
     */
    public function index(): void
    {
        $this->wajibLogin();

        if (Auth::isPeminjam()) {
            $this->dashboardPeminjam();
            return;
        }

        $this->dashboardPengelola();
    }

    /**
     * Dashboard untuk admin dan petugas.
     *
     * @return void
     */
    private function dashboardPengelola(): void
    {
        $data = [
            'judul'      => 'Dashboard',
            'statistik'  => $this->peminjamanModel->statistik(),
            'menunggu'   => $this->peminjamanModel->menungguPersetujuan(5),
            'terlambat'  => $this->peminjamanModel->terlambat(5),
            'stokMenipis'=> $this->alatModel->stokMenipis(2, 5),
            'perRole'    => $this->userModel->hitungPerRole(),
            'rekapBulan' => $this->peminjamanModel->rekapBulanan((int) date('Y')),
        ];

        // Log aktifitas hanya relevan (dan boleh dilihat) oleh admin.
        $data['logTerbaru'] = Auth::isAdmin() ? $this->logModel->terbaru(8) : [];

        $this->view('dashboard', $data);
    }

    /**
     * Dashboard untuk peminjam.
     *
     * @return void
     */
    private function dashboardPeminjam(): void
    {
        $idUser = Auth::id();

        $this->view('dashboard_peminjam', [
            'judul'      => 'Dashboard',
            'statistik'  => $this->peminjamanModel->statistikPeminjam($idUser),
            'riwayat'    => $this->peminjamanModel->cari(['id_user' => $idUser], 5, 0),
            'alatBaru'   => $this->alatModel->cari('', 0, true, 6, 0),
        ]);
    }
}
