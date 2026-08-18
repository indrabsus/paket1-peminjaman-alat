<?php
/**
 * Halaman daftar alat.
 *
 * Variabel yang dikirim controller:
 *   string $judul   judul halaman
 *   array  $daftar  baris alat dari view v_alat_lengkap
 *
 * Karena datanya diambil dari VIEW, setiap baris sudah memuat
 * `nama_kategori` — tidak perlu query tambahan di sini.
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Kelola Alat</h1>
        <p class="subtitle">Data alat beserta ketersediaan stoknya.</p>
    </div>

    <a href="index.php?page=alat&aksi=tambah" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-2"></i>Tambah Alat
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Kondisi</th>
                    <th class="text-center">Stok</th>
                    <th>Lokasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
<?php
/* ---------------------------------------------------------------------
 * TODO 27 - Tampilkan setiap baris alat.
 *
 * Polanya sama dengan TODO 11 pada modul Kategori, hanya kolomnya lebih
 * banyak. Hapus blok komentar ini, lalu tulis kode aslinya:
 *
 *   <?php $nomor = 1; ?>
 *   <?php foreach ($daftar as $a): ?>
 *       <tr>
 *           <td class="text-muted"><?= $nomor++ ?></td>
 *           <td><code><?= e($a['kode_alat']) ?></code></td>
 *           <td>
 *               <div class="fw-semibold"><?= e($a['nama_alat']) ?></div>
 *               <?php if (!empty($a['merk'])): ?>
 *                   <div class="small text-muted"><?= e($a['merk']) ?></div>
 *               <?php endif; ?>
 *           </td>
 *           <td><span class="badge text-bg-light border"><?= e($a['nama_kategori']) ?></span></td>
 *           <td><?= badgeKondisi($a['kondisi']) ?></td>
 *
 *           TODO 28 diletakkan di sini (kolom stok)
 *
 *           <td class="small text-muted"><?= e($a['lokasi'] ?: '-') ?></td>
 *           <td class="text-end text-nowrap">
 *
 *               Tombol Ubah dan Hapus, sama persis dengan TODO 12
 *               pada modul Kategori. Ganti page=kategori menjadi
 *               page=alat.
 *
 *           </td>
 *       </tr>
 *   <?php endforeach; ?>
 *
 * DUA FUNGSI PEMBANTU BARU
 *
 *   badgeKondisi($kondisi)
 *       Mengubah 'rusak_ringan' menjadi lencana kuning bertuliskan
 *       "Rusak Ringan". Sudah tersedia di Core/Helper.php, jadi tidak
 *       perlu menulis if-else panjang di sini.
 *
 *   $a['lokasi'] ?: '-'
 *       Tanda ?: menampilkan '-' bila nilainya kosong. Lebih ringkas
 *       daripada menulis if-else, dan tabel tidak terlihat bolong.
 * ---------------------------------------------------------------------
 */

/* ---------------------------------------------------------------------
 * TODO 28 - Kolom stok dengan warna sesuai jumlah.
 *
 * Tampilkan stok tersedia dibanding stok fisik, misalnya "7 / 10".
 * Warnanya ikut berubah supaya stok menipis langsung terlihat:
 *
 *   <td class="text-center">
 *       <?php $tersedia = (int) $a['stok_tersedia']; ?>
 *       <span class="badge text-bg-<?= $tersedia === 0
 *             ? 'danger'
 *             : ($tersedia <= 2 ? 'warning text-dark' : 'success') ?>">
 *           <?= $tersedia ?> / <?= (int) $a['stok'] ?>
 *       </span>
 *   </td>
 *
 * Bentuk bertingkat seperti di atas adalah operator ternary bersarang:
 *
 *   kondisi ? hasil_bila_benar : (kondisi2 ? hasil2 : hasil3)
 *
 * Artinya: kalau habis merah, kalau tinggal dua atau kurang kuning,
 * selain itu hijau. Jangan bersarang lebih dari dua tingkat — sesudah
 * itu justru lebih mudah dibaca memakai if-else biasa.
 *
 * INGAT: stok_tersedia lebih kecil dari stok berarti ada unit yang
 * sedang dipinjam. Itu normal, bukan kesalahan data.
 * ---------------------------------------------------------------------
 */
?>
            </tbody>
        </table>
    </div>
</div>

<?php
/* ---------------------------------------------------------------------
 * TANTANGAN TAMBAHAN - kerjakan setelah TODO 27 dan 28 berjalan.
 *
 * Tambahkan pesan saat data masih kosong, persis seperti pada modul
 * Kategori:
 *
 *   <?php if (empty($daftar)): ?>
 *       <div class="empty-state">
 *           <i class="fa-solid fa-box-open"></i>
 *           Belum ada alat. Klik "Tambah Alat" untuk memulai.
 *       </div>
 *   <?php else: ?>
 *       ... tabelnya di sini ...
 *   <?php endif; ?>
 * ---------------------------------------------------------------------
 */
?>
