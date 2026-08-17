<?php
/**
 * Front Controller
 *
 * Satu-satunya titik masuk aplikasi. Seluruh permintaan diarahkan ke
 * controller yang sesuai berdasarkan parameter ?page= dan &aksi=.
 *
 * Contoh: index.php?page=alat&aksi=ubah&id=3
 *
 * @package PeminjamanAlat
 */

// ---------------------------------------------------------------------
// Pemuatan berkas inti
// ---------------------------------------------------------------------
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/Core/Auth.php';
require_once __DIR__ . '/Core/Flash.php';
require_once __DIR__ . '/Core/Helper.php';
require_once __DIR__ . '/Core/Model.php';
require_once __DIR__ . '/Core/Controller.php';

/**
 * Autoloader sederhana untuk kelas Controller dan Model.
 *
 * @param  string $kelas
 * @return void
 */
spl_autoload_register(static function (string $kelas): void {
    foreach (['Controllers', 'Models', 'Core'] as $folder) {
        $berkas = BASE_PATH . '/' . $folder . '/' . $kelas . '.php';
        if (is_file($berkas)) {
            require_once $berkas;
            return;
        }
    }
});

Auth::mulai();

// ---------------------------------------------------------------------
// Pembacaan rute
// ---------------------------------------------------------------------
$page = isset($_GET['page']) ? trim((string) $_GET['page']) : '';
$aksi = isset($_GET['aksi']) ? trim((string) $_GET['aksi']) : 'index';

// Halaman bawaan: dashboard bila sudah login, login bila belum.
if ($page === '') {
    $page = Auth::check() ? 'dashboard' : 'login';
}

/**
 * Tabel rute.
 *
 * Struktur: 'page' => ['aksi' => [NamaController, namaMethod]]
 * Setiap controller memeriksa sendiri hak akses yang dibutuhkan.
 */
$rute = [
    // ---------------- Autentikasi ----------------
    'login' => [
        'index' => [AuthController::class, 'login'],
    ],
    'proseslogin' => [
        'index' => [AuthController::class, 'prosesLogin'],
    ],
    'logout' => [
        'index' => [AuthController::class, 'logout'],
    ],
    'profil' => [
        'index'  => [AuthController::class, 'profil'],
        'simpan' => [AuthController::class, 'simpanProfil'],
    ],

    // ---------------- Dashboard ----------------
    'dashboard' => [
        'index' => [DashboardController::class, 'index'],
    ],

    // ---------------- Master: User (admin) ----------------
    'user' => [
        'index'  => [UserController::class, 'index'],
        'tambah' => [UserController::class, 'tambah'],
        'ubah'   => [UserController::class, 'ubah'],
        'simpan' => [UserController::class, 'simpan'],
        'hapus'  => [UserController::class, 'hapus'],
    ],

    // ---------------- Master: Kategori (admin) ----------------
    'kategori' => [
        'index'  => [KategoriController::class, 'index'],
        'tambah' => [KategoriController::class, 'tambah'],
        'ubah'   => [KategoriController::class, 'ubah'],
        'simpan' => [KategoriController::class, 'simpan'],
        'hapus'  => [KategoriController::class, 'hapus'],
    ],

    // ---------------- Master: Alat ----------------
    'alat' => [
        'index'  => [AlatController::class, 'index'],
        'detail' => [AlatController::class, 'detail'],
        'tambah' => [AlatController::class, 'tambah'],
        'ubah'   => [AlatController::class, 'ubah'],
        'simpan' => [AlatController::class, 'simpan'],
        'hapus'  => [AlatController::class, 'hapus'],
    ],

    // ---------------- Transaksi: Peminjaman ----------------
    'peminjaman' => [
        'index'       => [PeminjamanController::class, 'index'],
        'detail'      => [PeminjamanController::class, 'detail'],
        'ajukan'      => [PeminjamanController::class, 'ajukan'],
        'simpanajuan' => [PeminjamanController::class, 'simpanAjuan'],
        'setujui'     => [PeminjamanController::class, 'setujui'],
        'batal'       => [PeminjamanController::class, 'batal'],
        'hapus'       => [PeminjamanController::class, 'hapus'],
        'persetujuan' => [PeminjamanController::class, 'persetujuan'],
    ],

    // ---------------- Transaksi: Pengembalian ----------------
    'pengembalian' => [
        'index'  => [PengembalianController::class, 'index'],
        'proses' => [PengembalianController::class, 'proses'],
        'form'   => [PengembalianController::class, 'form'],
        'simpan' => [PengembalianController::class, 'simpan'],
        'detail' => [PengembalianController::class, 'detail'],
        'ubah'   => [PengembalianController::class, 'ubah'],
        'hapus'  => [PengembalianController::class, 'hapus'],
    ],

    // ---------------- Laporan (petugas & admin) ----------------
    'laporan' => [
        'index' => [LaporanController::class, 'index'],
        'cetak' => [LaporanController::class, 'cetak'],
        'csv'   => [LaporanController::class, 'csv'],
    ],

    // ---------------- Log Aktifitas (admin) ----------------
    'log' => [
        'index'     => [LogController::class, 'index'],
        'bersihkan' => [LogController::class, 'bersihkan'],
    ],
];

// ---------------------------------------------------------------------
// Penyaluran permintaan
// ---------------------------------------------------------------------
if (!isset($rute[$page][$aksi])) {
    http_response_code(404);
    $judul = '404 - Tidak Ditemukan';
    $pesan = 'Halaman yang Anda cari tidak ditemukan.';

    require BASE_PATH . '/components/header.php';
    require BASE_PATH . '/components/menu.php';
    require BASE_PATH . '/page/error.php';
    require BASE_PATH . '/components/footer.php';
    exit;
}

[$namaKelas, $namaMethod] = $rute[$page][$aksi];

$controller = new $namaKelas();
$controller->$namaMethod();
