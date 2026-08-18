<?php
/**
 * Front Controller
 *
 * Satu-satunya titik masuk aplikasi. Seluruh permintaan diarahkan ke
 * controller yang sesuai berdasarkan parameter ?page= dan &aksi=.
 *
 * Contoh: index.php?page=kategori&aksi=ubah&id=3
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
 * Berkat autoloader ini, controller dan model baru cukup diletakkan di
 * foldernya masing-masing tanpa perlu ditulis require satu per satu.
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
 *
 * ---------------------------------------------------------------------
 * LANGKAH 4 - MENDAFTARKAN MODUL BARU
 * ---------------------------------------------------------------------
 * Modul baru TIDAK akan bisa dibuka sebelum didaftarkan di sini.
 * Inilah "saklar" yang menyalakan modul yang sudah Anda rakit.
 *
 * Contoh untuk modul Kategori:
 *
 *   'kategori' => [
 *       'index'  => [KategoriController::class, 'index'],
 *       'tambah' => [KategoriController::class, 'tambah'],
 *       'ubah'   => [KategoriController::class, 'ubah'],
 *       'simpan' => [KategoriController::class, 'simpan'],
 *       'hapus'  => [KategoriController::class, 'hapus'],
 *   ],
 *
 * Aksi yang tidak terdaftar otomatis menghasilkan halaman 404.
 * ---------------------------------------------------------------------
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

    // ---------------- Modul buatan siswa ----------------
    // Tambahkan rute modul baru Anda di bawah baris ini.

    'alat' => [
        'index'  => [AlatController::class, 'index'],
        'tambah' => [AlatController::class, 'tambah'],
        'simpan' => [AlatController::class, 'simpan'],
        'ubah'   => [AlatController::class, 'ubah'],
        'hapus'  => [AlatController::class, 'hapus'],
    ],

    'kategori' => [
        'index'  => [KategoriController::class, 'index'],
        'tambah' => [KategoriController::class, 'tambah'],
        'simpan' => [KategoriController::class, 'simpan'],
        'ubah'   => [KategoriController::class, 'ubah'],
        'hapus'  => [KategoriController::class, 'hapus'],
    ],

];

// ---------------------------------------------------------------------
// Penyaluran permintaan
// ---------------------------------------------------------------------
if (!isset($rute[$page][$aksi])) {
    http_response_code(404);
    $judul = '404 - Tidak Ditemukan';
    $pesan = 'Halaman yang Anda cari tidak ditemukan. '
           . 'Bila ini modul baru, pastikan rutenya sudah didaftarkan di index.php.';

    require BASE_PATH . '/components/header.php';
    require BASE_PATH . '/components/menu.php';
    require BASE_PATH . '/page/error.php';
    require BASE_PATH . '/components/footer.php';
    exit;
}

[$namaKelas, $namaMethod] = $rute[$page][$aksi];

$controller = new $namaKelas();
$controller->$namaMethod();
