<?php
/**
 * Kelas AlatModel
 *
 * Mengelola data tabel `alat`.
 *
 * TENTANG stok DAN stok_tersedia
 *
 *   stok           jumlah fisik seluruhnya, misalnya 10 unit
 *   stok_tersedia  sisa yang masih boleh dipinjam, misalnya 7 unit
 *                  (berarti 3 unit sedang dipinjam orang)
 *
 * Kolom stok_tersedia tidak perlu diisi saat menambah alat baru. Basis
 * data punya trigger bernama trg_alat_before_insert yang otomatis
 * menyamakannya dengan stok.
 *
 * @package PeminjamanAlat\Models
 */
class AlatModel extends Model
{
    /** @var string Nama tabel di basis data. */
    protected string $table = 'alat';

    /**
     * Kolom yang boleh diisi.
     *
     * `stok_tersedia` ikut terdaftar karena model perlu mengubahnya
     * sendiri saat stok fisik disesuaikan. Nilainya TIDAK pernah diambil
     * dari formulir — kalau diambil dari form, pengguna bisa mengarang
     * jumlah stok yang tersedia.
     *
     * @var array<int, string>
     */
    protected array $fillable = [
        'kode_alat', 'nama_alat', 'id_kategori', 'merk', 'spesifikasi',
        'kondisi', 'stok', 'stok_tersedia', 'lokasi',
    ];

    /**
     * Mengambil seluruh alat lengkap dengan nama kategorinya.
     *
     * Input  : tidak ada.
     * Proses : baca dari VIEW `v_alat_lengkap`.
     * Output : array baris alat, masing-masing sudah memuat nama_kategori.
     *
     * @return array<int, array<string, mixed>>
     */
    public function semuaDenganKategori(): array
    {
        // Tabel `alat` hanya menyimpan id_kategori berupa angka. Supaya
        // yang tampil nama kategorinya, dibutuhkan JOIN. Query JOIN itu
        // sudah disiapkan sekali saja di basis data sebagai VIEW, jadi
        // di sini cukup dibaca seperti tabel biasa.
        return $this->db->fetchAll(
            "SELECT * FROM `v_alat_lengkap` ORDER BY `nama_alat` ASC"
        );
    }


    // =================================================================
    // Method di bawah dikerjakan pada pertemuan berikutnya.
    // =================================================================

    /**
     * Memeriksa apakah alat sedang terlibat peminjaman aktif.
     *
     * @param  int $id
     * @return bool
     */
    public function sedangDipinjam(int $id): bool
    {
        // TODO 19 - dikerjakan pada Pertemuan 9 (hapus data)
        return false;
    }

    /**
     * Memperbarui alat sekaligus menyesuaikan stok tersedia.
     *
     * @param  int                  $id
     * @param  array<string, mixed> $data
     * @return int
     */
    public function perbarui(int $id, array $data): int
    {
        // TODO 20 - dikerjakan pada Pertemuan 8 (ubah data)
        return $this->update($id, $data);
    }

    /**
     * Membuat kode alat berikutnya secara otomatis.
     *
     * @return string
     */
    public function kodeBerikutnya(): string
    {
        $urut = $this->count() + 1;

        do {
            $kode = 'ALT-' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
            $urut++;
        } while ($this->exists('kode_alat', $kode));

        return $kode;
    }
}
