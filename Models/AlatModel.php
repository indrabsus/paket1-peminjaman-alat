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


    /**
     * Memeriksa apakah alat sedang terlibat peminjaman aktif.
     *
     * Dipakai sebagai pengaman sebelum menghapus.
     *
     * Input  : id alat.
     * Proses : hitung baris detail_peminjaman milik alat ini yang
     *          peminjamannya masih diajukan atau disetujui.
     * Output : true bila sedang dipinjam, false bila aman dihapus.
     *
     * @param  int $id
     * @return bool
     */
    public function sedangDipinjam(int $id): bool
    {
        // Status 'ditolak' dan 'selesai' tidak dihitung, karena alatnya
        // sudah tidak dipegang siapa pun.
        $jumlah = (int) $this->db->fetchColumn(
            "SELECT COUNT(*)
               FROM `detail_peminjaman` d
               INNER JOIN `peminjaman` p ON p.`id` = d.`id_peminjaman`
              WHERE d.`id_alat` = ?
                AND p.`status` IN ('diajukan','disetujui')",
            [$id]
        );

        return $jumlah > 0;
    }

    /**
     * Memperbarui alat sekaligus menyesuaikan stok tersedia.
     *
     * CONTOH KASUS
     *   Alat berstok 10 dengan stok_tersedia 7, berarti 3 unit sedang
     *   dipinjam. Admin menambah stok fisik menjadi 15. Stok tersedia
     *   yang benar adalah 15 - 3 = 12, BUKAN 15.
     *
     *   Kalau langsung diisi 15, aplikasi akan mengira 3 unit yang ada
     *   di tangan orang masih tersimpan di gudang.
     *
     * Input  : id alat dan data baru dari formulir.
     * Proses : hitung jumlah yang sedang dipinjam, lalu susun ulang
     *          stok_tersedia berdasarkan stok fisik yang baru.
     * Output : jumlah baris yang terpengaruh.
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

        $stokBaru = (int) $data['stok'];
        $dipinjam = (int) $lama['stok'] - (int) $lama['stok_tersedia'];

        // Stok tidak mungkin 2 kalau 3 unit sedang di tangan orang.
        //
        // Model tidak boleh menampilkan pesan ke layar, itu bukan
        // tugasnya. Yang bisa dilakukan adalah MELEMPAR kesalahan, lalu
        // controller yang menangkap dan mengubahnya jadi pesan ramah.
        if ($stokBaru < $dipinjam) {
            throw new RuntimeException(
                "Stok tidak boleh kurang dari {$dipinjam} karena sedang dipinjam."
            );
        }

        $data['stok_tersedia'] = $stokBaru - $dipinjam;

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
