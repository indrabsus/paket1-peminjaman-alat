<?php
/**
 * Kelas LogModel
 *
 * Mencatat dan menampilkan jejak aktifitas pengguna (audit trail).
 *
 * @package PeminjamanAlat\Models
 */
class LogModel extends Model
{
    protected string $table      = 'log_aktifitas';
    protected string $primaryKey = 'id';

    protected array $fillable = ['id_user', 'modul', 'aksi', 'keterangan', 'ip_address'];

    /**
     * Mencatat satu aktifitas.
     *
     * Input  : modul, aksi, keterangan, dan id user (default: user aktif).
     * Proses : simpan baris log beserta alamat IP.
     * Output : ID log yang tersimpan.
     *
     * @param  string   $modul
     * @param  string   $aksi
     * @param  string   $keterangan
     * @param  int|null $idUser
     * @return int
     */
    public function catat(string $modul, string $aksi, string $keterangan = '', ?int $idUser = null): int
    {
        $idUser = $idUser ?? (Auth::id() ?: null);

        return $this->create([
            'id_user'    => $idUser,
            'modul'      => $modul,
            'aksi'       => $aksi,
            'keterangan' => $keterangan,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }

    /**
     * Daftar log dengan filter modul, aksi, user, dan rentang tanggal.
     *
     * @param  array<string, mixed> $filter
     * @param  int                  $limit
     * @param  int                  $offset
     * @return array<int, array<string, mixed>>
     */
    public function cari(array $filter = [], int $limit = 20, int $offset = 0): array
    {
        [$where, $params] = $this->bangunFilter($filter);

        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll(
            "SELECT l.*, u.`nama` AS `nama_user`, u.`username`, u.`role`
               FROM `log_aktifitas` l
               LEFT JOIN `user` u ON u.`id` = l.`id_user`
              WHERE {$where}
              ORDER BY l.`id` DESC LIMIT ? OFFSET ?",
            $params
        );
    }

    /**
     * Menghitung total hasil filter.
     *
     * @param  array<string, mixed> $filter
     * @return int
     */
    public function hitungCari(array $filter = []): int
    {
        [$where, $params] = $this->bangunFilter($filter);

        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*)
               FROM `log_aktifitas` l
               LEFT JOIN `user` u ON u.`id` = l.`id_user`
              WHERE {$where}",
            $params
        );
    }

    /**
     * Menyusun klausa WHERE beserta parameternya.
     *
     * @param  array<string, mixed> $filter
     * @return array{0: string, 1: array}
     */
    private function bangunFilter(array $filter): array
    {
        $where  = '1 = 1';
        $params = [];

        if (!empty($filter['modul'])) {
            $where   .= ' AND l.`modul` = ?';
            $params[] = $filter['modul'];
        }

        if (!empty($filter['aksi'])) {
            $where   .= ' AND l.`aksi` = ?';
            $params[] = $filter['aksi'];
        }

        if (!empty($filter['id_user'])) {
            $where   .= ' AND l.`id_user` = ?';
            $params[] = (int) $filter['id_user'];
        }

        if (!empty($filter['cari'])) {
            $where   .= ' AND (l.`keterangan` LIKE ? OR u.`nama` LIKE ?)';
            $kunci    = '%' . $filter['cari'] . '%';
            $params[] = $kunci;
            $params[] = $kunci;
        }

        if (!empty($filter['dari'])) {
            $where   .= ' AND DATE(l.`waktu`) >= ?';
            $params[] = $filter['dari'];
        }

        if (!empty($filter['sampai'])) {
            $where   .= ' AND DATE(l.`waktu`) <= ?';
            $params[] = $filter['sampai'];
        }

        return [$where, $params];
    }

    /**
     * Aktifitas terbaru untuk ditampilkan di dashboard.
     *
     * @param  int $limit
     * @return array<int, array<string, mixed>>
     */
    public function terbaru(int $limit = 8): array
    {
        return $this->db->fetchAll(
            "SELECT l.*, u.`nama` AS `nama_user`, u.`role`
               FROM `log_aktifitas` l
               LEFT JOIN `user` u ON u.`id` = l.`id_user`
              ORDER BY l.`id` DESC LIMIT ?",
            [$limit]
        );
    }

    /**
     * Daftar modul unik (untuk isian dropdown filter).
     *
     * @return array<int, string>
     */
    public function daftarModul(): array
    {
        $baris = $this->db->fetchAll(
            "SELECT DISTINCT `modul` FROM `log_aktifitas` ORDER BY `modul` ASC"
        );
        return array_column($baris, 'modul');
    }

    /**
     * Menghapus log yang lebih tua dari sekian hari.
     *
     * @param  int $hari
     * @return int Jumlah baris terhapus.
     */
    public function bersihkan(int $hari = 90): int
    {
        return $this->db->execute(
            "DELETE FROM `log_aktifitas` WHERE `waktu` < DATE_SUB(NOW(), INTERVAL ? DAY)",
            [$hari]
        );
    }
}
