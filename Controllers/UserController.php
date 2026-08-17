<?php
/**
 * Kelas UserController
 *
 * CRUD data pengguna. Seluruh aksi hanya boleh diakses oleh admin.
 *
 * @package PeminjamanAlat\Controllers
 */
class UserController extends Controller
{
    private UserModel $userModel;
    private LogModel  $logModel;

    public function __construct()
    {
        // Penjagaan privilege dilakukan sekali di konstruktor.
        $this->wajibRole(ROLE_ADMIN);

        $this->userModel = new UserModel();
        $this->logModel  = new LogModel();
    }

    /**
     * Menampilkan daftar pengguna dengan pencarian dan paginasi.
     *
     * @return void
     */
    public function index(): void
    {
        $cari     = (string) $this->get('cari');
        $role     = (string) $this->get('role');
        $halaman  = max(1, (int) $this->get('hal', 1));
        $offset   = ($halaman - 1) * ITEM_PER_HALAMAN;

        $total      = $this->userModel->hitungCari($cari, $role);
        $totalHal   = (int) ceil($total / ITEM_PER_HALAMAN);

        $this->view('user/index', [
            'judul'    => 'Kelola User',
            'daftar'   => $this->userModel->cari($cari, $role, ITEM_PER_HALAMAN, $offset),
            'cari'     => $cari,
            'role'     => $role,
            'halaman'  => $halaman,
            'totalHal' => $totalHal,
            'total'    => $total,
        ]);
    }

    /**
     * Menampilkan formulir tambah pengguna.
     *
     * @return void
     */
    public function tambah(): void
    {
        $this->view('user/form', [
            'judul' => 'Tambah User',
            'user'  => null,
        ]);
    }

    /**
     * Menampilkan formulir ubah pengguna.
     *
     * @return void
     */
    public function ubah(): void
    {
        $id   = (int) $this->get('id');
        $user = $this->userModel->find($id);

        if ($user === null) {
            Flash::gagal('Data user tidak ditemukan.');
            $this->redirect('index.php?page=user');
        }

        $this->view('user/form', [
            'judul' => 'Ubah User',
            'user'  => $user,
        ]);
    }

    /**
     * Menyimpan data pengguna (tambah maupun ubah).
     *
     * Input  : field formulir dari $_POST.
     * Proses : validasi -> cek keunikan username -> simpan/perbarui -> log.
     * Output : redirect ke daftar user dengan pesan hasil.
     *
     * @return void
     */
    public function simpan(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?page=user');
        }

        $this->wajibCsrf('index.php?page=user');

        $id      = (int) $this->post('id', 0);
        $ubahan  = $id > 0;
        $kembali = 'index.php?page=user&aksi=' . ($ubahan ? "ubah&id={$id}" : 'tambah');

        $data = [
            'username' => (string) $this->post('username'),
            'nama'     => (string) $this->post('nama'),
            'email'    => (string) $this->post('email'),
            'no_hp'    => (string) $this->post('no_hp'),
            'alamat'   => (string) $this->post('alamat'),
            'role'     => (string) $this->post('role'),
            'status'   => (string) $this->post('status', 'aktif'),
            'password' => (string) $this->post('password'),
        ];

        // ---------- Validasi ----------
        $galat = [];

        if ($data['username'] === '') {
            $galat[] = 'Username wajib diisi';
        } elseif (preg_match('/^[a-zA-Z0-9_]{3,50}$/', $data['username']) !== 1) {
            $galat[] = 'Username 3-50 karakter, hanya huruf, angka, dan garis bawah';
        } elseif ($this->userModel->exists('username', $data['username'], $ubahan ? $id : null)) {
            $galat[] = 'Username sudah dipakai';
        }

        if ($data['nama'] === '') {
            $galat[] = 'Nama wajib diisi';
        }

        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $galat[] = 'Format email tidak valid';
        }

        if (!in_array($data['role'], [ROLE_ADMIN, ROLE_PETUGAS, ROLE_PEMINJAM], true)) {
            $galat[] = 'Role tidak valid';
        }

        if (!in_array($data['status'], ['aktif', 'nonaktif'], true)) {
            $galat[] = 'Status tidak valid';
        }

        if (!$ubahan && $data['password'] === '') {
            $galat[] = 'Password wajib diisi untuk user baru';
        }

        if ($data['password'] !== '' && strlen($data['password']) < 6) {
            $galat[] = 'Password minimal 6 karakter';
        }

        // Admin tidak boleh menonaktifkan atau menurunkan role dirinya sendiri.
        if ($ubahan && $id === Auth::id()) {
            if ($data['role'] !== ROLE_ADMIN) {
                $galat[] = 'Anda tidak dapat mengubah role akun sendiri';
            }
            if ($data['status'] !== 'aktif') {
                $galat[] = 'Anda tidak dapat menonaktifkan akun sendiri';
            }
        }

        if ($galat !== []) {
            Flash::gagal(implode('. ', $galat) . '.');
            $this->redirect($kembali);
        }

        // ---------- Simpan ----------
        if ($ubahan) {
            $this->userModel->perbarui($id, $data);
            $this->logModel->catat('user', 'ubah',
                "Mengubah data user: {$data['username']} ({$data['role']})");
            Flash::sukses('Data user berhasil diperbarui.');
        } else {
            $this->userModel->simpanBaru($data);
            $this->logModel->catat('user', 'tambah',
                "Menambah user baru: {$data['username']} ({$data['role']})");
            Flash::sukses('User baru berhasil ditambahkan.');
        }

        $this->redirect('index.php?page=user');
    }

    /**
     * Menghapus pengguna.
     *
     * @return void
     */
    public function hapus(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?page=user');
        }

        $this->wajibCsrf('index.php?page=user');

        $id   = (int) $this->post('id');
        $user = $this->userModel->find($id);

        if ($user === null) {
            Flash::gagal('Data user tidak ditemukan.');
            $this->redirect('index.php?page=user');
        }

        if ($id === Auth::id()) {
            Flash::gagal('Anda tidak dapat menghapus akun sendiri.');
            $this->redirect('index.php?page=user');
        }

        try {
            $this->userModel->delete($id);
            $this->logModel->catat('user', 'hapus', "Menghapus user: {$user['username']}");
            Flash::sukses('User berhasil dihapus.');
        } catch (Throwable $e) {
            // Foreign key menahan penghapusan bila user punya riwayat transaksi.
            Flash::gagal('User tidak dapat dihapus karena masih memiliki data peminjaman. '
                       . 'Nonaktifkan akun sebagai gantinya.');
        }

        $this->redirect('index.php?page=user');
    }
}
