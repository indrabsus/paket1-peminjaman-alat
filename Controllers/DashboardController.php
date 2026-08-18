<?php
/**
 * Kelas DashboardController
 *
 * Menampilkan halaman awal setelah pengguna berhasil login.
 *
 * Controller ini sengaja dibuat sesederhana mungkin: ia hanya memanggil
 * satu view tanpa mengambil data apa pun. Gunakan berkas ini sebagai
 * contoh bentuk controller paling minimal.
 *
 * @package PeminjamanAlat\Controllers
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard.
     *
     * Input  : tidak ada.
     * Proses : memastikan pengguna sudah login.
     * Output : halaman page/dashboard.php.
     *
     * @return void
     */
    public function index(): void
    {
        $this->wajibLogin();

        $this->view('dashboard', [
            'judul' => 'Dashboard',
        ]);
    }
}
