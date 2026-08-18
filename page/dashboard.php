<?php
/**
 * Dashboard - halaman awal setelah login.
 *
 * Variabel dari controller: string $judul
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p class="subtitle">
            Selamat datang, <?= e(Auth::nama()) ?> &middot; <?= tanggalIndo(date('Y-m-d')) ?>
        </p>
    </div>
    <?= badgeRole(Auth::role()) ?>
</div>

<div class="row g-3">

    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-list-check me-2 text-primary"></i>Langkah Membuat Modul CRUD
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Kerjakan berurutan. Rute sengaja diletakkan di langkah 4 —
                    rakit dulu semuanya, saklar dinyalakan belakangan.
                </p>

                <ol class="list-group list-group-numbered list-group-flush">
                    <li class="list-group-item">
                        <div class="fw-semibold">Model</div>
                        <div class="small text-muted">
                            Buat <code>Models/NamaModel.php</code>, <code>extends Model</code>.
                            Cukup isi <code>$table</code> dan <code>$fillable</code> —
                            fungsi simpan, ubah, dan hapus sudah diwarisi.
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-semibold">Controller</div>
                        <div class="small text-muted">
                            Buat <code>Controllers/NamaController.php</code>,
                            <code>extends Controller</code>. Mulai dari method
                            <code>index()</code> saja.
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-semibold">View</div>
                        <div class="small text-muted">
                            Buat <code>page/nama/index.php</code>. Tampilkan tabel
                            sederhana dulu, percantik belakangan.
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-semibold">Rute</div>
                        <div class="small text-muted">
                            Daftarkan di <code>index.php</code>.
                            <strong>Baru di sini modulnya bisa dibuka di browser.</strong>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="fw-semibold">Menu</div>
                        <div class="small text-muted">
                            Tambahkan di <code>components/menu.php</code> supaya
                            muncul di sidebar.
                        </div>
                    </li>
                </ol>

                <p class="small text-muted mb-0 mt-3">
                    Urutan pengerjaan fitur: <strong>tampil data</strong> dulu,
                    baru tambah, ubah, lalu hapus. Daftar data harus bisa dilihat
                    lebih dulu supaya Anda tahu apakah "tambah" benar-benar berhasil.
                </p>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa-solid fa-layer-group me-2 text-success"></i>Tugas Tiap Lapisan
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Lapisan</th>
                            <th>Tugas</th>
                            <th>Dilarang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>page/</code></td>
                            <td>Menampilkan</td>
                            <td class="text-danger">Query database</td>
                        </tr>
                        <tr>
                            <td><code>Controllers/</code></td>
                            <td>Validasi &amp; alur</td>
                            <td class="text-danger">Menulis SQL</td>
                        </tr>
                        <tr>
                            <td><code>Models/</code></td>
                            <td>Ambil &amp; simpan</td>
                            <td class="text-danger">Mencetak HTML</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-toolbox me-2 text-secondary"></i>Sudah Tersedia
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    Bagian ini sudah jadi. Pakai saja, tidak perlu dibuat ulang.
                </p>
                <ul class="small mb-0 ps-3">
                    <li>Login, logout, dan sesi pengguna</li>
                    <li>Tampilan: header, sidebar, footer</li>
                    <li>Paginasi (<code>components/paginasi.php</code>)</li>
                    <li>Koneksi database dan CRUD dasar (<code>Core/Model.php</code>)</li>
                    <li>Pesan notifikasi (<code>Flash::sukses()</code>, <code>Flash::gagal()</code>)</li>
                    <li>Struktur tabel — lihat <code>docs/01-ERD.md</code></li>
                </ul>
            </div>
        </div>
    </div>

</div>
