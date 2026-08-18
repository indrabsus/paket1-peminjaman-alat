<?php
/**
 * Kelas AlatModel
 *
 * Mengelola data tabel `alat`.
 *
 * =====================================================================
 * MODUL KEDUA - ALAT
 * =====================================================================
 * Kerjakan setelah modul Kategori selesai. Polanya sama persis, tetapi
 * ada tiga hal baru yang belum muncul di Kategori:
 *
 *   1. RELASI    - setiap alat wajib punya kategori (kolom id_kategori)
 *   2. ANGKA     - kolom stok berupa angka, perlu validasi tersendiri
 *   3. TRIGGER   - kolom stok_tersedia diisi otomatis oleh basis data
 *
 * TENTANG stok DAN stok_tersedia
 *
 *   stok           jumlah fisik seluruhnya, misalnya 10 unit
 *   stok_tersedia  sisa yang masih boleh dipinjam, misalnya 7 unit
 *                  (berarti 3 unit sedang dipinjam orang)
 *
 * Anda TIDAK perlu mengisi stok_tersedia saat menambah alat baru.
 * Basis data punya trigger bernama trg_alat_before_insert yang otomatis
 * menyamakannya dengan stok. Cukup isi stok, sisanya diurus basis data.
 *
 * Lihat `database/peminjaman_alat.sql` bagian TRIGGER bila penasaran.
 * =====================================================================
 *
 * @package PeminjamanAlat\Models
 */
class AlatModel extends Model
{
    // -----------------------------------------------------------------
    // TODO 16 - Tulis nama tabel di basis data.
    // -----------------------------------------------------------------
    protected string $table = '';

    // -----------------------------------------------------------------
    // TODO 17 - Tulis daftar kolom yang boleh diisi.
    //
    // Kolom yang ada di tabel `alat`:
    //   kode_alat, nama_alat, id_kategori, merk, spesifikasi,
    //   kondisi, stok, stok_tersedia, lokasi, gambar
    //
    // Sertakan `stok_tersedia`, tetapi JANGAN pernah mengambil nilainya
    // dari formulir. Kolom itu hanya diisi oleh model sendiri (lihat
    // TODO 20) dan oleh trigger basis data. Kalau diambil dari form,
    // pengguna bisa mengarang jumlah stok sesukanya.
    //
    // Kolom `gambar` boleh dilewati dulu, karena fitur unggah foto
    // belum ada.
    //
    // Jangan sertakan `id`, `created_at`, dan `updated_at`.
    // -----------------------------------------------------------------
    protected array $fillable = [];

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
        // -------------------------------------------------------------
        // TODO 18 - Ambil data dari view v_alat_lengkap.
        //
        // MASALAHNYA: tabel `alat` hanya menyimpan id_kategori berupa
        // angka (misalnya 1), bukan namanya. Kalau ditampilkan apa
        // adanya, pengguna cuma melihat angka 1, bukan "Elektronik".
        //
        // Biasanya ini diselesaikan dengan JOIN. Tetapi query JOIN yang
        // sama akan ditulis berulang-ulang di banyak tempat. Karena itu
        // JOIN-nya sudah disiapkan sekali saja di basis data sebagai
        // VIEW bernama v_alat_lengkap.
        //
        // VIEW dipakai persis seperti tabel biasa:
        //
        //     SELECT * FROM `v_alat_lengkap` ORDER BY `nama_alat` ASC
        //
        // Kolom yang tersedia di view: id, kode_alat, nama_alat, merk,
        // kondisi, stok, stok_tersedia, lokasi, id_kategori, dan
        // nama_kategori.
        //
        // Petunjuk: pakai $this->db->fetchAll("...") yang mengembalikan
        //           banyak baris sekaligus.
        // -------------------------------------------------------------

        return [];   // ganti baris ini
    }

    /**
     * Memeriksa apakah alat sedang terlibat peminjaman aktif.
     *
     * Dipakai sebagai pengaman sebelum menghapus.
     *
     * Input  : id alat.
     * Proses : cari baris detail_peminjaman milik alat ini yang
     *          peminjamannya masih berstatus diajukan atau disetujui.
     * Output : true bila sedang dipinjam, false bila aman dihapus.
     *
     * @param  int $id
     * @return bool
     */
    public function sedangDipinjam(int $id): bool
    {
        // -------------------------------------------------------------
        // TODO 19 - Hitung peminjaman aktif untuk alat ini.
        //
        // Sama seperti dipakai() pada KategoriModel, hanya querynya
        // lebih panjang karena melibatkan dua tabel:
        //
        //     SELECT COUNT(*)
        //       FROM `detail_peminjaman` d
        //       INNER JOIN `peminjaman` p ON p.`id` = d.`id_peminjaman`
        //      WHERE d.`id_alat` = ?
        //        AND p.`status` IN ('diajukan','disetujui')
        //
        // Status 'ditolak' dan 'selesai' tidak dihitung, karena alatnya
        // sudah tidak dipegang siapa pun.
        //
        // Petunjuk: pakai $this->db->fetchColumn($sql, [$id]),
        //           lalu kembalikan true bila hasilnya lebih dari 0.
        // -------------------------------------------------------------

        return false;   // ganti baris ini
    }

    /**
     * Memperbarui alat sekaligus menyesuaikan stok tersedia.
     *
     * Input  : id alat dan data baru dari formulir.
     * Proses : hitung berapa unit yang sedang dipinjam, lalu susun ulang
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
        // -------------------------------------------------------------
        // TODO 20 (LANJUTAN) - Sesuaikan stok tersedia saat stok diubah.
        //
        // Kerjakan setelah CRUD dasar berjalan. Bagian ini yang paling
        // sering keliru, jadi baca pelan-pelan.
        //
        // CONTOH KASUS
        //   Sebuah alat punya stok 10, stok_tersedia 7.
        //   Artinya 3 unit sedang dipinjam orang.
        //   Admin menambah stok fisik menjadi 15.
        //   Maka stok_tersedia yang benar adalah 15 - 3 = 12, BUKAN 15.
        //
        // Kalau langsung diisi 15, aplikasi akan mengira 3 unit yang
        // sedang dipinjam itu masih ada di gudang.
        //
        // LANGKAHNYA
        //   a. Ambil data lama:      $lama = $this->find($id);
        //      Bila null, kembalikan 0 saja.
        //
        //   b. Hitung yang sedang dipinjam:
        //        $dipinjam = (int) $lama['stok'] - (int) $lama['stok_tersedia'];
        //
        //   c. Tolak bila stok baru lebih kecil dari yang sedang dipinjam.
        //      Stok tidak mungkin 2 kalau 3 unit sedang di tangan orang:
        //
        //        if ((int) $data['stok'] < $dipinjam) {
        //            throw new RuntimeException(
        //                "Stok tidak boleh kurang dari {$dipinjam} karena sedang dipinjam."
        //            );
        //        }
        //
        //   d. Susun stok_tersedia yang baru:
        //        $data['stok_tersedia'] = (int) $data['stok'] - $dipinjam;
        //
        //   e. Simpan:  return $this->update($id, $data);
        //
        // Tentang throw: ini cara memberi tahu pemanggil bahwa terjadi
        // kesalahan yang tidak bisa ditangani di sini. Controller yang
        // akan menangkapnya dengan try/catch, lalu menampilkannya
        // sebagai pesan ke pengguna. Lihat TODO 24.
        // -------------------------------------------------------------

        return $this->update($id, $data);   // ganti baris ini
    }

    /**
     * Membuat kode alat berikutnya secara otomatis.
     *
     * Input  : tidak ada.
     * Proses : hitung jumlah alat, tambah 1, susun jadi ALT-001.
     * Output : string kode baru.
     *
     * @return string
     */
    public function kodeBerikutnya(): string
    {
        // Polanya sama persis dengan kodeBerikutnya() pada KategoriModel,
        // hanya awalannya berbeda. Silakan salin lalu sesuaikan.
        $urut = $this->count() + 1;

        do {
            $kode = 'ALT-' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
            $urut++;
        } while ($this->exists('kode_alat', $kode));

        return $kode;
    }
}
