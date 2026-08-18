<?php
/**
 * Kelas KategoriModel
 *
 * Mengelola data tabel `kategori`.
 *
 * Perhatikan tulisan `extends Model` di bawah. Karena mewarisi kelas
 * Model, berkas ini sudah otomatis punya fungsi-fungsi berikut tanpa
 * perlu ditulis lagi:
 *
 *   $this->all('nama_kategori ASC')   ambil semua baris
 *   $this->find($id)                  ambil satu baris berdasarkan id
 *   $this->create($data)              simpan baris baru
 *   $this->update($id, $data)         perbarui baris
 *   $this->delete($id)                hapus baris
 *   $this->exists('kolom', $nilai)    cek apakah nilai sudah dipakai
 *
 * Itulah sebabnya berkas ini sangat pendek.
 *
 * @package PeminjamanAlat\Models
 */
class KategoriModel extends Model
{
    /** @var string Nama tabel di basis data. */
    protected string $table = 'kategori';

    /**
     * Kolom yang boleh diisi lewat formulir.
     *
     * Ini pengaman: kolom yang TIDAK terdaftar di sini akan diabaikan
     * saat create() dan update(). Jadi meskipun ada yang mengirim field
     * palsu bernama `id` atau `created_at`, nilainya tidak akan ikut
     * tersimpan.
     *
     * @var array<int, string>
     */
    protected array $fillable = ['kode_kategori', 'nama_kategori', 'keterangan'];


    // =================================================================
    // Method di bawah tidak diwariskan dari kelas Model, karena
    // aturannya khusus untuk kategori.
    // =================================================================

    /**
     * Memeriksa apakah kategori masih dipakai oleh alat.
     *
     * Input  : id kategori.
     * Proses : hitung jumlah baris di tabel `alat` dengan id_kategori tsb.
     * Output : true bila masih dipakai, false bila aman dihapus.
     *
     * @param  int $id
     * @return bool
     */
    public function dipakai(int $id): bool
    {
        // Tanda tanya adalah penampung nilai. Nilainya dikirim terpisah
        // lewat array di argumen kedua, tidak disambung ke dalam teks
        // query. Inilah yang membuat aplikasi aman dari SQL Injection.
        $jumlah = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `alat` WHERE `id_kategori` = ?",
            [$id]
        );

        return $jumlah > 0;
    }

    /**
     * Membuat kode kategori berikutnya secara otomatis.
     *
     * Input  : tidak ada.
     * Proses : hitung jumlah kategori, tambah 1, susun jadi KTG-001.
     * Output : string kode baru.
     *
     * @return string
     */
    public function kodeBerikutnya(): string
    {
        $urut = $this->count() + 1;

        // Bila ada kategori yang pernah dihapus, kode hasil hitungan bisa
        // bentrok dengan yang sudah ada. Naikkan angkanya sampai benar-
        // benar belum terpakai.
        do {
            $kode = 'KTG-' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
            $urut++;
        } while ($this->exists('kode_kategori', $kode));

        return $kode;
    }
}
