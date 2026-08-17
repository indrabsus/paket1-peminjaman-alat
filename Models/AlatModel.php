<?php
/**
 * Kelas AlatModel
 *
 * Mengelola master alat. Stok tersedia disinkronkan oleh TRIGGER di
 * basis data, sehingga model tidak mengubahnya secara manual kecuali
 * saat admin menyesuaikan stok fisik.
 *
 * @package PeminjamanAlat\Models
 */
class AlatModel extends Model
{
    protected string $table      = 'alat';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'kode_alat', 'nama_alat', 'id_kategori', 'merk', 'spesifikasi',
        'kondisi', 'stok', 'stok_tersedia', 'lokasi', 'gambar',
    ];

    /**
     * Daftar alat lengkap dengan nama kategori, mendukung filter & paginasi.
     *
     * @param  string $cari
     * @param  int    $idKategori    0 = semua kategori
     * @param  bool   $hanyaTersedia Tampilkan hanya yang stoknya > 0.
     * @param  int    $limit
     * @param  int    $offset
     * @return array<int, array<string, mixed>>
     */
    public function cari(
        string $cari = '',
        int $idKategori = 0,
        bool $hanyaTersedia = false,
        int $limit = 10,
        int $offset = 0
    ): array {
        $sql    = "SELECT * FROM `v_alat_lengkap` WHERE 1 = 1";
        $params = [];

        if ($cari !== '') {
            $sql     .= " AND (`nama_alat` LIKE ? OR `kode_alat` LIKE ? OR `merk` LIKE ?)";
            $kunci    = '%' . $cari . '%';
            $params[] = $kunci;
            $params[] = $kunci;
            $params[] = $kunci;
        }

        if ($idKategori > 0) {
            $sql     .= " AND `id_kategori` = ?";
            $params[] = $idKategori;
        }

        if ($hanyaTersedia) {
            $sql .= " AND `stok_tersedia` > 0 AND `kondisi` <> 'rusak_berat'";
        }

        $sql     .= " ORDER BY `nama_alat` ASC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Menghitung total hasil pencarian (untuk paginasi).
     *
     * @param  string $cari
     * @param  int    $idKategori
     * @param  bool   $hanyaTersedia
     * @return int
     */
    public function hitungCari(string $cari = '', int $idKategori = 0, bool $hanyaTersedia = false): int
    {
        $sql    = "SELECT COUNT(*) FROM `v_alat_lengkap` WHERE 1 = 1";
        $params = [];

        if ($cari !== '') {
            $sql     .= " AND (`nama_alat` LIKE ? OR `kode_alat` LIKE ? OR `merk` LIKE ?)";
            $kunci    = '%' . $cari . '%';
            $params[] = $kunci;
            $params[] = $kunci;
            $params[] = $kunci;
        }

        if ($idKategori > 0) {
            $sql     .= " AND `id_kategori` = ?";
            $params[] = $idKategori;
        }

        if ($hanyaTersedia) {
            $sql .= " AND `stok_tersedia` > 0 AND `kondisi` <> 'rusak_berat'";
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }

    /**
     * Mengambil satu alat lengkap dengan nama kategorinya.
     *
     * @param  int $id
     * @return array<string, mixed>|null
     */
    public function detail(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM `v_alat_lengkap` WHERE `id` = ? LIMIT 1", [$id]
        );
    }

    /**
     * Menyimpan alat baru; stok tersedia mengikuti stok fisik.
     *
     * @param  array<string, mixed> $data
     * @return int
     */
    public function simpanBaru(array $data): int
    {
        $data['stok_tersedia'] = (int) $data['stok'];
        return $this->create($data);
    }

    /**
     * Memperbarui alat sekaligus menyesuaikan stok tersedia.
     *
     * Selisih stok fisik lama dan baru ditambahkan ke stok tersedia agar
     * jumlah alat yang sedang dipinjam tetap terhitung benar.
     *
     * @param  int                  $id
     * @param  array<string, mixed> $data
     * @return int
     * @throws RuntimeException Bila stok baru lebih kecil dari jumlah dipinjam.
     */
    public function perbarui(int $id, array $data): int
    {
        $lama = $this->find($id);
        if ($lama === null) {
            return 0;
        }

        $stokLama = (int) $lama['stok'];
        $stokBaru = (int) $data['stok'];
        $dipinjam = $stokLama - (int) $lama['stok_tersedia'];

        if ($stokBaru < $dipinjam) {
            throw new RuntimeException(
                "Stok tidak boleh kurang dari {$dipinjam} karena sedang dipinjam."
            );
        }

        $data['stok_tersedia'] = $stokBaru - $dipinjam;
        return $this->update($id, $data);
    }

    /**
     * Memeriksa apakah alat sedang terlibat peminjaman aktif.
     *
     * @param  int $id
     * @return bool
     */
    public function sedangDipinjam(int $id): bool
    {
        return ((int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `detail_peminjaman` d
               INNER JOIN `peminjaman` p ON p.`id` = d.`id_peminjaman`
              WHERE d.`id_alat` = ? AND p.`status` IN ('diajukan','disetujui')",
            [$id]
        )) > 0;
    }

    /**
     * Membuat kode alat berikutnya, mis. ALT-011.
     *
     * @return string
     */
    public function kodeBerikutnya(): string
    {
        $urut = (int) $this->db->fetchColumn("SELECT COUNT(*) FROM `alat`") + 1;

        do {
            $kode = 'ALT-' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
            $urut++;
        } while ($this->exists('kode_alat', $kode));

        return $kode;
    }

    /**
     * Alat dengan stok tersedia menipis (untuk peringatan dashboard).
     *
     * @param  int $batas
     * @param  int $limit
     * @return array<int, array<string, mixed>>
     */
    public function stokMenipis(int $batas = 2, int $limit = 5): array
    {
        return $this->db->fetchAll(
            "SELECT `kode_alat`, `nama_alat`, `stok`, `stok_tersedia`, `nama_kategori`
               FROM `v_alat_lengkap`
              WHERE `stok_tersedia` <= ?
              ORDER BY `stok_tersedia` ASC, `nama_alat` ASC
              LIMIT ?",
            [$batas, $limit]
        );
    }

    /**
     * Alat paling sering dipinjam (untuk laporan).
     *
     * @param  int $limit
     * @return array<int, array<string, mixed>>
     */
    public function terpopuler(int $limit = 5): array
    {
        return $this->db->fetchAll(
            "SELECT a.`kode_alat`, a.`nama_alat`, k.`nama_kategori`,
                    SUM(d.`jumlah`) AS `total_dipinjam`,
                    COUNT(DISTINCT d.`id_peminjaman`) AS `frekuensi`
               FROM `detail_peminjaman` d
               INNER JOIN `alat` a     ON a.`id` = d.`id_alat`
               INNER JOIN `kategori` k ON k.`id` = a.`id_kategori`
               INNER JOIN `peminjaman` p ON p.`id` = d.`id_peminjaman`
              WHERE p.`status` <> 'ditolak'
              GROUP BY a.`id`
              ORDER BY `total_dipinjam` DESC
              LIMIT ?",
            [$limit]
        );
    }
}
