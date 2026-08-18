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
    // BAGIAN LANJUTAN - dikerjakan pada Pertemuan 5 (hapus data)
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
        // -------------------------------------------------------------
        // TODO 3 - Hitung jumlah alat pada kategori ini.
        //
        // Petunjuk: pakai $this->db->fetchColumn() yang mengembalikan
        //           satu nilai saja. Bentuk pemanggilannya:
        //
        //     $this->db->fetchColumn("SELECT ... WHERE ... = ?", [$id]);
        //
        // PENTING: tulis tanda tanya sebagai penampung nilai, JANGAN
        // menyambung variabel langsung ke dalam teks query. Tanda tanya
        // itulah yang membuat aplikasi aman dari SQL Injection.
        // -------------------------------------------------------------

        return false;   // ganti baris ini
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
        // -------------------------------------------------------------
        // TODO 4 - Susun kode otomatis.
        //
        // Petunjuk:
        //   $this->count()                          jumlah baris saat ini
        //   str_pad($angka, 3, '0', STR_PAD_LEFT)   ubah 5 menjadi "005"
        // -------------------------------------------------------------

        return 'KTG-001';   // ganti baris ini
    }
}
