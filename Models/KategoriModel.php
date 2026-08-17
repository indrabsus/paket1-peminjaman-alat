<?php
/**
 * Kelas KategoriModel
 *
 * Mengelola master kategori alat.
 *
 * @package PeminjamanAlat\Models
 */
class KategoriModel extends Model
{
    protected string $table      = 'kategori';
    protected string $primaryKey = 'id';

    protected array $fillable = ['kode_kategori', 'nama_kategori', 'keterangan'];

    /**
     * Daftar kategori beserta jumlah alat di dalamnya.
     *
     * @param  string $cari
     * @param  int    $limit
     * @param  int    $offset
     * @return array<int, array<string, mixed>>
     */
    public function cari(string $cari = '', int $limit = 10, int $offset = 0): array
    {
        $sql    = "SELECT k.*, COUNT(a.`id`) AS `jumlah_alat`
                     FROM `kategori` k
                     LEFT JOIN `alat` a ON a.`id_kategori` = k.`id`
                    WHERE 1 = 1";
        $params = [];

        if ($cari !== '') {
            $sql     .= " AND (k.`nama_kategori` LIKE ? OR k.`kode_kategori` LIKE ?)";
            $kunci    = '%' . $cari . '%';
            $params[] = $kunci;
            $params[] = $kunci;
        }

        $sql     .= " GROUP BY k.`id` ORDER BY k.`nama_kategori` ASC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Menghitung total hasil pencarian.
     *
     * @param  string $cari
     * @return int
     */
    public function hitungCari(string $cari = ''): int
    {
        if ($cari === '') {
            return $this->count();
        }

        $kunci = '%' . $cari . '%';
        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `kategori`
              WHERE `nama_kategori` LIKE ? OR `kode_kategori` LIKE ?",
            [$kunci, $kunci]
        );
    }

    /**
     * Seluruh kategori untuk dropdown.
     *
     * @return array<int, array<string, mixed>>
     */
    public function untukPilihan(): array
    {
        return $this->db->fetchAll(
            "SELECT `id`, `kode_kategori`, `nama_kategori`
               FROM `kategori` ORDER BY `nama_kategori` ASC"
        );
    }

    /**
     * Memeriksa apakah kategori masih dipakai oleh alat.
     *
     * @param  int $id
     * @return bool
     */
    public function dipakai(int $id): bool
    {
        return ((int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `alat` WHERE `id_kategori` = ?", [$id]
        )) > 0;
    }

    /**
     * Membuat kode kategori berikutnya, mis. KTG-005.
     *
     * @return string
     */
    public function kodeBerikutnya(): string
    {
        $urut = (int) $this->db->fetchColumn("SELECT COUNT(*) FROM `kategori`") + 1;

        // Pastikan kode benar-benar unik bila ada data yang pernah dihapus.
        do {
            $kode = 'KTG-' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
            $urut++;
        } while ($this->exists('kode_kategori', $kode));

        return $kode;
    }
}
