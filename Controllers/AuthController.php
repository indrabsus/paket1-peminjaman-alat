<?php
/**
 * Kelas AuthController
 *
 * Menangani proses login, logout, dan halaman profil pengguna.
 *
 * @package PeminjamanAlat\Controllers
 */
class AuthController extends Controller
{
    private UserModel $userModel;
    private LogModel  $logModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->logModel  = new LogModel();
    }

    /**
     * Menampilkan formulir login.
     * Pengguna yang sudah login langsung diarahkan ke dashboard.
     *
     * @return void
     */
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('index.php?page=dashboard');
        }

        $this->viewPolos('login', ['judul' => 'Login']);
    }

    /**
     * Memproses formulir login.
     *
     * Input  : username dan password dari $_POST.
     * Proses : validasi kelengkapan -> UserModel::autentikasi() ->
     *          buat sesi -> catat log.
     * Output : redirect ke dashboard bila sukses, kembali ke login
     *          dengan pesan kesalahan bila gagal.
     *
     * @return void
     */
    public function prosesLogin(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?page=login');
        }

        $this->wajibCsrf('index.php?page=login');

        $username = (string) $this->post('username');
        $password = (string) $this->post('password');

        if ($username === '' || $password === '') {
            Flash::gagal('Username dan password wajib diisi.');
            $this->redirect('index.php?page=login');
        }

        $user = $this->userModel->autentikasi($username, $password);

        if ($user === null) {
            // Pesan sengaja dibuat umum agar tidak membocorkan
            // username mana yang benar-benar terdaftar.
            $this->logModel->catat('auth', 'login_gagal',
                "Percobaan login gagal untuk username: {$username}", null);

            Flash::gagal('Username atau password salah.');
            $this->redirect('index.php?page=login');
        }

        Auth::login($user);
        $this->logModel->catat('auth', 'login', "User {$user['username']} berhasil login");

        Flash::sukses('Selamat datang, ' . $user['nama'] . '!');
        $this->redirect('index.php?page=dashboard');
    }

    /**
     * Mengakhiri sesi pengguna.
     *
     * @return void
     */
    public function logout(): void
    {
        if (Auth::check()) {
            $this->logModel->catat('auth', 'logout', 'User ' . Auth::username() . ' logout');
        }

        Auth::logout();
        Flash::info('Anda telah keluar dari sistem.');
        $this->redirect('index.php?page=login');
    }

    /**
     * Menampilkan halaman profil pengguna aktif.
     *
     * @return void
     */
    public function profil(): void
    {
        $this->wajibLogin();

        $user = $this->userModel->find(Auth::id());
        if ($user === null) {
            Auth::logout();
            $this->redirect('index.php?page=login');
        }

        $this->view('profil', [
            'judul' => 'Profil Saya',
            'user'  => $user,
        ]);
    }

    /**
     * Menyimpan perubahan profil (termasuk ganti password).
     *
     * @return void
     */
    public function simpanProfil(): void
    {
        $this->wajibLogin();
        $this->wajibCsrf('index.php?page=profil');

        $id   = Auth::id();
        $user = $this->userModel->find($id);

        if ($user === null) {
            $this->redirect('index.php?page=login');
        }

        $data = [
            'nama'   => (string) $this->post('nama'),
            'email'  => (string) $this->post('email'),
            'no_hp'  => (string) $this->post('no_hp'),
            'alamat' => (string) $this->post('alamat'),
        ];

        if ($data['nama'] === '') {
            Flash::gagal('Nama tidak boleh kosong.');
            $this->redirect('index.php?page=profil');
        }

        // Ganti password hanya bila kolom diisi dan password lama benar.
        $passwordBaru = (string) $this->post('password_baru');
        if ($passwordBaru !== '') {
            $passwordLama = (string) $this->post('password_lama');

            if ($this->userModel->autentikasi($user['username'], $passwordLama) === null) {
                Flash::gagal('Password lama tidak sesuai.');
                $this->redirect('index.php?page=profil');
            }

            if (strlen($passwordBaru) < 6) {
                Flash::gagal('Password baru minimal 6 karakter.');
                $this->redirect('index.php?page=profil');
            }

            if ($passwordBaru !== (string) $this->post('konfirmasi_password')) {
                Flash::gagal('Konfirmasi password tidak cocok.');
                $this->redirect('index.php?page=profil');
            }

            $data['password'] = $passwordBaru;
        }

        $this->userModel->perbarui($id, $data);
        $_SESSION['nama'] = $data['nama'];

        $this->logModel->catat('profil', 'ubah', 'Memperbarui data profil sendiri');

        Flash::sukses('Profil berhasil diperbarui.');
        $this->redirect('index.php?page=profil');
    }
}
