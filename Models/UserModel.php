<?php
/**
 * Kelas UserModel
 *
 * Mengelola data pengguna beserta autentikasi.
 *
 * @package PeminjamanAlat\Models
 */
class UserModel extends Model
{
    protected string $table      = 'user';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'username', 'password', 'nama', 'email',
        'no_hp', 'alamat', 'role', 'status',
    ];

    /**
     * Memverifikasi kredensial login.
     *
     * Input  : username dan password mentah.
     * Proses : ambil user aktif -> cocokkan hash password.
     * Output : baris user bila cocok, null bila gagal.
     *
     * @param  string $username
     * @param  string $password
     * @return array<string, mixed>|null
     */
    public function autentikasi(string $username, string $password): ?array
    {
        $user = $this->db->fetchOne(
            "SELECT * FROM `user` WHERE `username` = ? AND `status` = 'aktif' LIMIT 1",
            [$username]
        );

        if ($user === null || !password_verify($password, $user['password'])) {
            return null;
        }

        // Perbarui hash bila algoritma bawaan PHP sudah berganti.
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $this->db->execute(
                "UPDATE `user` SET `password` = ? WHERE `id` = ?",
                [password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]
            );
        }

        unset($user['password']);
        return $user;
    }

    /**
     * Daftar pengguna dengan pencarian, filter role, dan paginasi.
     *
     * @param  string $cari
     * @param  string $role  '' = semua
     * @param  int    $limit
     * @param  int    $offset
     * @return array<int, array<string, mixed>>
     */
    public function cari(string $cari = '', string $role = '', int $limit = 10, int $offset = 0): array
    {
        $sql    = "SELECT `id`, `username`, `nama`, `email`, `no_hp`, `role`, `status`, `created_at`
                     FROM `user` WHERE 1 = 1";
        $params = [];

        if ($cari !== '') {
            $sql     .= " AND (`nama` LIKE ? OR `username` LIKE ? OR `email` LIKE ?)";
            $kunci    = '%' . $cari . '%';
            $params[] = $kunci;
            $params[] = $kunci;
            $params[] = $kunci;
        }

        if ($role !== '') {
            $sql     .= " AND `role` = ?";
            $params[] = $role;
        }

        $sql     .= " ORDER BY `id` DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Menghitung total hasil pencarian (untuk paginasi).
     *
     * @param  string $cari
     * @param  string $role
     * @return int
     */
    public function hitungCari(string $cari = '', string $role = ''): int
    {
        $sql    = "SELECT COUNT(*) FROM `user` WHERE 1 = 1";
        $params = [];

        if ($cari !== '') {
            $sql     .= " AND (`nama` LIKE ? OR `username` LIKE ? OR `email` LIKE ?)";
            $kunci    = '%' . $cari . '%';
            $params[] = $kunci;
            $params[] = $kunci;
            $params[] = $kunci;
        }

        if ($role !== '') {
            $sql     .= " AND `role` = ?";
            $params[] = $role;
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }

    /**
     * Menyimpan pengguna baru dengan password ter-hash.
     *
     * @param  array<string, mixed> $data
     * @return int ID pengguna baru.
     */
    public function simpanBaru(array $data): int
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->create($data);
    }

    /**
     * Memperbarui pengguna. Password hanya diubah bila diisi.
     *
     * @param  int                  $id
     * @param  array<string, mixed> $data
     * @return int
     */
    public function perbarui(int $id, array $data): int
    {
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        return $this->update($id, $data);
    }

    /**
     * Mengambil seluruh peminjam aktif (untuk dropdown admin).
     *
     * @return array<int, array<string, mixed>>
     */
    public function daftarPeminjam(): array
    {
        return $this->db->fetchAll(
            "SELECT `id`, `nama`, `username` FROM `user`
              WHERE `role` = 'peminjam' AND `status` = 'aktif'
              ORDER BY `nama` ASC"
        );
    }

    /**
     * Menghitung jumlah pengguna per role.
     *
     * @return array<string, int>
     */
    public function hitungPerRole(): array
    {
        $baris = $this->db->fetchAll(
            "SELECT `role`, COUNT(*) AS `jumlah` FROM `user` GROUP BY `role`"
        );

        $hasil = [ROLE_ADMIN => 0, ROLE_PETUGAS => 0, ROLE_PEMINJAM => 0];
        foreach ($baris as $b) {
            $hasil[$b['role']] = (int) $b['jumlah'];
        }
        return $hasil;
    }
}
