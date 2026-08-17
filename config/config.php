<?php
/**
 * Konfigurasi umum aplikasi.
 *
 * @package PeminjamanAlat
 */

// ---------------------------------------------------------------------
// Identitas aplikasi
// ---------------------------------------------------------------------
define('APP_NAME',     'SIPALAT');
define('APP_LONGNAME', 'Sistem Informasi Peminjaman Alat');
define('APP_VERSION',  '1.0.0');

// ---------------------------------------------------------------------
// Koneksi basis data
//
// Nilai di bawah adalah bawaan XAMPP/Laragon (user root tanpa password).
// Bila server Anda memakai password atau port lain, JANGAN mengubahnya
// di berkas ini. Salin `config.local.contoh.php` menjadi
// `config.local.php` lalu sesuaikan di sana.
//
// `config.local.php` diabaikan oleh Git, sehingga kredensial komputer
// Anda tidak ikut terunggah saat proyek ini dibagikan.
// ---------------------------------------------------------------------
if (is_file(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');
defined('DB_NAME') || define('DB_NAME', 'peminjaman_alat');
defined('DB_PORT') || define('DB_PORT', 3306);

// ---------------------------------------------------------------------
// Aturan bisnis
// ---------------------------------------------------------------------
define('DENDA_PER_HARI',   5000);   // dipakai bila tabel pengaturan kosong
define('MAKS_HARI_PINJAM', 7);
define('ITEM_PER_HALAMAN', 10);     // LIMIT untuk paginasi

// ---------------------------------------------------------------------
// Daftar role
// ---------------------------------------------------------------------
define('ROLE_ADMIN',    'admin');
define('ROLE_PETUGAS',  'petugas');
define('ROLE_PEMINJAM', 'peminjam');

// ---------------------------------------------------------------------
// Path & URL dasar
// ---------------------------------------------------------------------
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL',  rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/'));

// ---------------------------------------------------------------------
// Zona waktu & pelaporan error
// ---------------------------------------------------------------------
date_default_timezone_set('Asia/Jakarta');

define('APP_DEBUG', true);          // set false saat produksi
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
