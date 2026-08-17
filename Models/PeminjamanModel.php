<?php
/**
 * Kelas PeminjamanModel
 *
 * Mengelola transaksi peminjaman. Operasi yang melibatkan banyak tabel
 * dijalankan lewat STORED PROCEDURE atau transaksi eksplisit dengan
 * COMMIT / ROLLBACK agar data selalu konsisten.
 *
 * @package PeminjamanAlat\Models
 */
class PeminjamanModel extends Model
{
    protected string $table      = 'peminjaman';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'kode_peminjaman', 'id_user', 'id_petugas', 'tgl_pinjam',
        'tgl_harus_kembali', 'tgl_approve', 'keperluan', 'catatan', 'status',
    ];

    /**
     * Daftar peminjaman dengan filter status, peminjam, dan rentang tanggal.
     *
     * @param  array<string, mixed> $filter status|id_user|cari|dari|sampai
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
            "SELECT * FROM `v_peminjaman_lengkap` WHERE {$where}
              ORDER BY `id` DESC LIMIT ? OFFSET ?",
            $params
        );
    }

    /**
     * Menghitung total hasil filter (untuk paginasi).
     *
     * @param  array<string, mixed> $filter
     * @return int
     */
    public function hitungCari(array $filter = []): int
    {
        [$where, $params] = $this->bangunFilter($filter);

        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `v_peminjaman_lengkap` WHERE {$where}",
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

        if (!empty($filter['status'])) {
            $where   .= ' AND `status` = ?';
            $params[] = $filter['status'];
        }

        if (!empty($filter['id_user'])) {
            $where   .= ' AND `id_user` = ?';
            $params[] = (int) $filter['id_user'];
        }

        if (!empty($filter['cari'])) {
            $where   .= ' AND (`kode_peminjaman` LIKE ? OR `nama_peminjam` LIKE ?)';
            $kunci    = '%' . $filter['cari'] . '%';
            $params[] = $kunci;
            $params[] = $kunci;
        }

        if (!empty($filter['dari'])) {
            $where   .= ' AND `tgl_pinjam` >= ?';
            $params[] = $filter['dari'];
        }

        if (!empty($filter['sampai'])) {
            $where   .= ' AND `tgl_pinjam` <= ?';
            $params[] = $filter['sampai'];
        }

        return [$where, $params];
    }

    /**
     * Mengambil satu peminjaman lengkap.
     *
     * @param  int $id
     * @return array<string, mixed>|null
     */
    public function detail(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM `v_peminjaman_lengkap` WHERE `id` = ? LIMIT 1", [$id]
        );
    }

    /**
     * Mengambil baris detail alat dari sebuah peminjaman.
     *
     * @param  int $idPeminjaman
     * @return array<int, array<string, mixed>>
     */
    public function detailAlat(int $idPeminjaman): array
    {
        return $this->db->fetchAll(
            "SELECT d.`id`, d.`id_alat`, d.`jumlah`, d.`jumlah_kembali`,
                    a.`kode_alat`, a.`nama_alat`, a.`merk`, k.`nama_kategori`
               FROM `detail_peminjaman` d
               INNER JOIN `alat` a     ON a.`id` = d.`id_alat`
               INNER JOIN `kategori` k ON k.`id` = a.`id_kategori`
              WHERE d.`id_peminjaman` = ?
              ORDER BY a.`nama_alat` ASC",
            [$idPeminjaman]
        );
    }

    /**
     * Mengajukan peminjaman satu jenis alat lewat STORED PROCEDURE.
     *
     * Input  : id peminjam, id alat, jumlah, tanggal pinjam & kembali, keperluan.
     * Proses : sp_ajukan_peminjaman melakukan validasi stok, insert header
     *          dan detail dalam satu transaksi (COMMIT / ROLLBACK).
     * Output : ['id' => int, 'pesan' => string]
     *
     * @param  int    $idUser
     * @param  int    $idAlat
     * @param  int    $jumlah
     * @param  string $tglPinjam
     * @param  string $tglKembali
     * @param  string $keperluan
     * @return array{id: int, pesan: string}
     */
    public function ajukan(
        int $idUser,
        int $idAlat,
        int $jumlah,
        string $tglPinjam,
        string $tglKembali,
        string $keperluan
    ): array {
        $out = $this->db->callProcedureOut(
            'sp_ajukan_peminjaman',
            [$idUser, $idAlat, $jumlah, $tglPinjam, $tglKembali, $keperluan],
            ['@id_peminjaman', '@pesan']
        );

        return [
            'id'    => (int) ($out['id_peminjaman'] ?? 0),
            'pesan' => (string) ($out['pesan'] ?? 'Terjadi kesalahan'),
        ];
    }

    /**
     * Mengajukan peminjaman banyak jenis alat sekaligus.
     *
     * Dijalankan sebagai satu transaksi di sisi PHP: bila salah satu alat
     * stoknya kurang, seluruh pengajuan dibatalkan (ROLLBACK).
     *
     * @param  int                              $idUser
     * @param  array<int, array{id_alat:int, jumlah:int}> $items
     * @param  string                           $tglPinjam
     * @param  string                           $tglKembali
     * @param  string                           $keperluan
     * @return array{id: int, pesan: string}
     */
    public function ajukanBanyak(
        int $idUser,
        array $items,
        string $tglPinjam,
        string $tglKembali,
        string $keperluan
    ): array {
        if ($items === []) {
            return ['id' => 0, 'pesan' => 'Belum ada alat yang dipilih'];
        }

        $this->db->beginTransaction();

        try {
            $kode = $this->kodeBerikutnya();

            $this->db->execute(
                "INSERT INTO `peminjaman`
                    (`kode_peminjaman`, `id_user`, `tgl_pinjam`,
                     `tgl_harus_kembali`, `keperluan`, `status`)
                 VALUES (?, ?, ?, ?, ?, 'diajukan')",
                [$kode, $idUser, $tglPinjam, $tglKembali, $keperluan]
            );

            $idPeminjaman = $this->db->lastInsertId();

            foreach ($items as $item) {
                $idAlat = (int) $item['id_alat'];
                $jumlah = (int) $item['jumlah'];

                // Kunci baris alat agar stok tidak diserobot transaksi lain.
                $alat = $this->db->fetchOne(
                    "SELECT `nama_alat`, `stok_tersedia` FROM `alat`
                      WHERE `id` = ? FOR UPDATE",
                    [$idAlat]
                );

                if ($alat === null) {
                    throw new RuntimeException("Alat dengan ID {$idAlat} tidak ditemukan");
                }

                if ((int) $alat['stok_tersedia'] < $jumlah) {
                    throw new RuntimeException(
                        "Stok '{$alat['nama_alat']}' tidak mencukupi "
                        . "(tersedia {$alat['stok_tersedia']}, diminta {$jumlah})"
                    );
                }

                // TRIGGER trg_detail_after_insert mengurangi stok tersedia.
                $this->db->execute(
                    "INSERT INTO `detail_peminjaman` (`id_peminjaman`, `id_alat`, `jumlah`)
                     VALUES (?, ?, ?)",
                    [$idPeminjaman, $idAlat, $jumlah]
                );
            }

            $this->db->commit();

            return ['id' => $idPeminjaman, 'pesan' => "Pengajuan berhasil dengan kode {$kode}"];
        } catch (Throwable $e) {
            $this->db->rollback();
            return ['id' => 0, 'pesan' => $e->getMessage()];
        }
    }

    /**
     * Menyetujui atau menolak peminjaman lewat STORED PROCEDURE.
     *
     * @param  int    $idPeminjaman
     * @param  int    $idPetugas
     * @param  bool   $setuju
     * @param  string $catatan
     * @return string Pesan hasil proses.
     */
    public function setujui(int $idPeminjaman, int $idPetugas, bool $setuju, string $catatan = ''): string
    {
        $out = $this->db->callProcedureOut(
            'sp_setujui_peminjaman',
            [$idPeminjaman, $idPetugas, $setuju ? 1 : 0, $catatan],
            ['@pesan']
        );

        return (string) ($out['pesan'] ?? 'Terjadi kesalahan');
    }

    /**
     * Menghapus peminjaman beserta detailnya (khusus admin).
     *
     * Stok dikembalikan otomatis oleh TRIGGER trg_detail_after_delete.
     *
     * @param  int $id
     * @return bool
     */
    public function hapus(int $id): bool
    {
        $this->db->beginTransaction();

        try {
            $this->db->execute("DELETE FROM `pengembalian` WHERE `id_peminjaman` = ?", [$id]);
            $this->db->execute("DELETE FROM `detail_peminjaman` WHERE `id_peminjaman` = ?", [$id]);
            $this->db->execute("DELETE FROM `peminjaman` WHERE `id` = ?", [$id]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollback();
            return false;
        }
    }

    /**
     * Peminjaman yang menunggu persetujuan petugas.
     *
     * @param  int $limit
     * @return array<int, array<string, mixed>>
     */
    public function menungguPersetujuan(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `v_peminjaman_lengkap`
              WHERE `status` = 'diajukan'
              ORDER BY `id` ASC LIMIT ?",
            [$limit]
        );
    }

    /**
     * Peminjaman aktif yang sudah melewati jatuh tempo.
     *
     * @param  int $limit
     * @return array<int, array<string, mixed>>
     */
    public function terlambat(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT *, DATEDIFF(CURDATE(), `tgl_harus_kembali`) AS `hari_telat`
               FROM `v_peminjaman_lengkap`
              WHERE `status` = 'disetujui' AND `tgl_harus_kembali` < CURDATE()
              ORDER BY `tgl_harus_kembali` ASC LIMIT ?",
            [$limit]
        );
    }

    /**
     * Membuat kode peminjaman berikutnya, mis. PJM-20260818-0001.
     *
     * @return string
     */
    public function kodeBerikutnya(): string
    {
        $urut = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `peminjaman` WHERE DATE(`created_at`) = CURDATE()"
        ) + 1;

        do {
            $kode = 'PJM-' . date('Ymd') . '-' . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
            $urut++;
        } while ($this->exists('kode_peminjaman', $kode));

        return $kode;
    }

    /**
     * Statistik ringkas untuk dashboard (lewat STORED PROCEDURE).
     *
     * @return array<string, mixed>
     */
    public function statistik(): array
    {
        $hasil = $this->db->callProcedure('sp_statistik_dashboard');
        return $hasil[0] ?? [];
    }

    /**
     * Statistik khusus satu peminjam.
     *
     * @param  int $idUser
     * @return array<string, mixed>
     */
    public function statistikPeminjam(int $idUser): array
    {
        return $this->db->fetchOne(
            "SELECT
                COUNT(*)                                            AS `total`,
                SUM(`status` = 'diajukan')                          AS `menunggu`,
                SUM(`status` = 'disetujui')                         AS `dipinjam`,
                SUM(`status` = 'selesai')                           AS `selesai`,
                SUM(`status` = 'ditolak')                           AS `ditolak`
             FROM `peminjaman` WHERE `id_user` = ?",
            [$idUser]
        ) ?? [];
    }

    /**
     * Rekap jumlah peminjaman per bulan pada tahun tertentu (untuk grafik).
     *
     * @param  int $tahun
     * @return array<int, int> Indeks 1..12.
     */
    public function rekapBulanan(int $tahun): array
    {
        $baris = $this->db->fetchAll(
            "SELECT MONTH(`tgl_pinjam`) AS `bulan`, COUNT(*) AS `jumlah`
               FROM `peminjaman`
              WHERE YEAR(`tgl_pinjam`) = ?
              GROUP BY MONTH(`tgl_pinjam`)",
            [$tahun]
        );

        $rekap = array_fill(1, 12, 0);
        foreach ($baris as $b) {
            $rekap[(int) $b['bulan']] = (int) $b['jumlah'];
        }
        return $rekap;
    }
}
