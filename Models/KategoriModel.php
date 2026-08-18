<?php
/**
 * Kelas KategoriModel
 *
 * Mengelola data tabel `kategori`.
 *
 * =====================================================================
 * LANGKAH 1 - MEMBUAT MODEL
 * =====================================================================
 * Ini berkas pertama yang dikerjakan saat membuat modul baru.
 *
 * Perhatikan tulisan `extends Model` di bawah. Karena mewarisi kelas
 * Model, berkas ini SUDAH otomatis punya fungsi-fungsi berikut tanpa
 * perlu Anda tulis lagi:
 *
 *   $this->all('nama_kategori ASC')   ambil semua baris
 *   $this->find($id)                  ambil satu baris berdasarkan id
 *   $this->findBy('kode', $nilai)     ambil satu baris berdasarkan kolom
 *   $this->create($data)              simpan baris baru, mengembalikan id
 *   $this->update($id, $data)         perbarui baris
 *   $this->delete($id)                hapus baris
 *   $this->count()                    hitung jumlah baris
 *   $this->exists('kolom', $nilai)    cek apakah nilai sudah dipakai
 *
 * Jadi untuk CRUD dasar, Anda hanya perlu mengisi dua TODO di bawah.
 * Lihat `Core/Model.php` bila penasaran isinya.
 * =====================================================================
 *
 * @package PeminjamanAlat\Models
 */
class KategoriModel extends Model
{
    // -----------------------------------------------------------------
    // TODO 1 - Tulis nama tabel di basis data.
    //
    // Petunjuk: buka `docs/01-ERD.md` bagian tabel `kategori`,
    //           atau lihat langsung di phpMyAdmin.
    // -----------------------------------------------------------------
    protected string $table = '';

    // -----------------------------------------------------------------
    // TODO 2 - Tulis daftar kolom yang boleh diisi lewat form.
    //
    // $fillable adalah pengaman: kolom yang TIDAK terdaftar di sini
    // akan diabaikan saat create() dan update(). Gunanya supaya
    // pengguna nakal tidak bisa mengubah kolom yang tidak seharusnya
    // (misalnya `id` atau `created_at`) dengan mengirim field palsu.
    //
    // Petunjuk: tulis nama kolomnya saja, TANPA `id` dan `created_at`.
    // Contoh bentuknya: ['kolom_satu', 'kolom_dua', 'kolom_tiga']
    // -----------------------------------------------------------------
    protected array $fillable = [];


    // =================================================================
    // BAGIAN LANJUTAN
    //
    // Dua method di bawah TIDAK diwariskan dari kelas Model karena
    // aturannya khusus untuk kategori. Kerjakan setelah CRUD dasar
    // (tampil, tambah, ubah, hapus) sudah berjalan.
    // =================================================================

    /**
     * Memeriksa apakah kategori masih dipakai oleh alat.
     *
     * Dipakai sebagai pengaman sebelum menghapus: kategori yang masih
     * memiliki alat tidak boleh dihapus, karena alatnya akan menjadi
     * "yatim" tanpa kategori.
     *
     * Input  : id kategori.
     * Proses : hitung jumlah baris di tabel `alat` yang id_kategori-nya
     *          sama dengan id tersebut.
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
        //
        // Setelah dapat angkanya, kembalikan true bila lebih dari 0.
        // -------------------------------------------------------------

        return false;   // ganti baris ini
    }

    /**
     * Membuat kode kategori berikutnya secara otomatis.
     *
     * Input  : tidak ada.
     * Proses : hitung jumlah kategori, tambah 1, lalu susun menjadi
     *          format KTG-001 (tiga digit, diawali nol bila perlu).
     * Output : string kode baru, misalnya "KTG-005".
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
        //   Gabungkan dengan awalan 'KTG-'
        //
        // Tantangan: bila ada kategori yang pernah dihapus, kode hasil
        // hitungan bisa bentrok dengan yang sudah ada. Pakai
        // $this->exists('kode_kategori', $kode) untuk memeriksanya, lalu
        // naikkan angkanya sampai benar-benar belum terpakai.
        // -------------------------------------------------------------

        return 'KTG-001';   // ganti baris ini
    }
}
