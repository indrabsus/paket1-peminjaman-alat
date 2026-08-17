<?php
/**
 * Kelas PengembalianModel
 *
 * Mengelola pengembalian alat dan perhitungan denda keterlambatan.
 * Perhitungan denda memakai FUNCTION fn_hitung_denda di basis data
 * sehingga aturannya konsisten dari sisi manapun data diakses.
 *
 * @package PeminjamanAlat\Models
 */
class PengembalianModel extends Model
{
    protected string $table      = 'pengembalian';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id_peminjaman', 'id_petugas', 'tgl_kembali',
        'terlambat_hari', 'denda', 'kondisi_alat', 'catatan',
    ];

    /**
     * Daftar pengembalian lengkap dengan data peminjaman dan peminjam.
     *
     * @param  array<string, mixed> $filter cari|dari|sampai|hanya_denda
     * @param  int                  $limit
     * @param  int                  $offset
     * @return array<int, array<string, mixed>>
     */
    public function cari(array $filter = [], int $limit = 10, int $offset = 0): array
    {
        [$where, $params] = $this->bangunFilter($filter);

        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll(
            "SELECT r.*, p.`kode_peminjaman`, p.`tgl_pinjam`, p.`tgl_harus_kembali`,
                    u.`nama` AS `nama_peminjam`, g.`nama` AS `nama_petugas`
               FROM `pengembalian` r
               INNER JOIN `peminjaman` p ON p.`id` = r.`id_peminjaman`
               INNER JOIN `user` u       ON u.`id` = p.`id_user`
               LEFT  JOIN `user` g       ON g.`id` = r.`id_petugas`
              WHERE {$where}
              ORDER BY r.`id` DESC LIMIT ? OFFSET ?",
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
               FROM `pengembalian` r
               INNER JOIN `peminjaman` p ON p.`id` = r.`id_peminjaman`
               INNER JOIN `user` u       ON u.`id` = p.`id_user`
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

        if (!empty($filter['cari'])) {
            $where   .= ' AND (p.`kode_peminjaman` LIKE ? OR u.`nama` LIKE ?)';
            $kunci    = '%' . $filter['cari'] . '%';
            $params[] = $kunci;
            $params[] = $kunci;
        }

        if (!empty($filter['id_user'])) {
            $where   .= ' AND p.`id_user` = ?';
            $params[] = (int) $filter['id_user'];
        }

        if (!empty($filter['dari'])) {
            $where   .= ' AND r.`tgl_kembali` >= ?';
            $params[] = $filter['dari'];
        }

        if (!empty($filter['sampai'])) {
            $where   .= ' AND r.`tgl_kembali` <= ?';
            $params[] = $filter['sampai'];
        }

        if (!empty($filter['hanya_denda'])) {
            $where .= ' AND r.`denda` > 0';
        }

        return [$where, $params];
    }

    /**
     * Mengambil satu pengembalian lengkap.
     *
     * @param  int $id
     * @return array<string, mixed>|null
     */
    public function detail(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT r.*, p.`kode_peminjaman`, p.`tgl_pinjam`, p.`tgl_harus_kembali`,
                    p.`id_user`, u.`nama` AS `nama_peminjam`, g.`nama` AS `nama_petugas`
               FROM `pengembalian` r
               INNER JOIN `peminjaman` p ON p.`id` = r.`id_peminjaman`
               INNER JOIN `user` u       ON u.`id` = p.`id_user`
               LEFT  JOIN `user` g       ON g.`id` = r.`id_petugas`
              WHERE r.`id` = ? LIMIT 1",
            [$id]
        );
    }

    /**
     * Memproses pengembalian lewat STORED PROCEDURE.
     *
     * Input  : id peminjaman, id petugas, tanggal kembali, kondisi, catatan.
     * Proses : sp_proses_pengembalian menghitung keterlambatan dan denda,
     *          menyimpan record, lalu menutup peminjaman dalam satu
     *          transaksi (COMMIT / ROLLBACK). TRIGGER mengembalikan stok.
     * Output : ['denda' => float, 'pesan' => string]
     *
     * @param  int    $idPeminjaman
     * @param  int    $idPetugas
     * @param  string $tglKembali
     * @param  string $kondisi
     * @param  string $catatan
     * @return array{denda: float, pesan: string}
     */
    public function proses(
        int $idPeminjaman,
        int $idPetugas,
        string $tglKembali,
        string $kondisi,
        string $catatan = ''
    ): array {
        $out = $this->db->callProcedureOut(
            'sp_proses_pengembalian',
            [$idPeminjaman, $idPetugas, $tglKembali, $kondisi, $catatan],
            ['@denda', '@pesan']
        );

        return [
            'denda' => (float) ($out['denda'] ?? 0),
            'pesan' => (string) ($out['pesan'] ?? 'Terjadi kesalahan'),
        ];
    }

    /**
     * Simulasi denda sebelum pengembalian benar-benar diproses.
     *
     * @param  string $tglHarusKembali
     * @param  string $tglKembali
     * @return array{terlambat: int, denda: float}
     */
    public function simulasiDenda(string $tglHarusKembali, string $tglKembali): array
    {
        $baris = $this->db->fetchOne(
            "SELECT fn_hitung_terlambat(?, ?) AS `terlambat`,
                    fn_hitung_denda(?, ?)     AS `denda`",
            [$tglHarusKembali, $tglKembali, $tglHarusKembali, $tglKembali]
        );

        return [
            'terlambat' => (int) ($baris['terlambat'] ?? 0),
            'denda'     => (float) ($baris['denda'] ?? 0),
        ];
    }

    /**
     * Peminjaman berstatus disetujui yang siap dikembalikan.
     *
     * @param  int $idUser 0 = semua peminjam (untuk petugas/admin).
     * @return array<int, array<string, mixed>>
     */
    public function siapDikembalikan(int $idUser = 0): array
    {
        $sql    = "SELECT * FROM `v_peminjaman_lengkap` WHERE `status` = 'disetujui'";
        $params = [];

        if ($idUser > 0) {
            $sql     .= " AND `id_user` = ?";
            $params[] = $idUser;
        }

        $sql .= " ORDER BY `tgl_harus_kembali` ASC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Rekap denda untuk laporan.
     *
     * @param  string $dari
     * @param  string $sampai
     * @return array<string, mixed>
     */
    public function rekapDenda(string $dari, string $sampai): array
    {
        return $this->db->fetchOne(
            "SELECT COUNT(*)                        AS `jumlah_transaksi`,
                    COALESCE(SUM(`terlambat_hari`),0) AS `total_hari_telat`,
                    COALESCE(SUM(`denda`),0)          AS `total_denda`,
                    SUM(`denda` > 0)                  AS `jumlah_kena_denda`
               FROM `pengembalian`
              WHERE `tgl_kembali` BETWEEN ? AND ?",
            [$dari, $sampai]
        ) ?? [];
    }
}
