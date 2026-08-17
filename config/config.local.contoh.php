<?php
/**
 * Contoh konfigurasi khusus komputer.
 *
 * CARA PAKAI
 * 1. Salin berkas ini menjadi `config.local.php` (di folder yang sama).
 * 2. Sesuaikan nilainya dengan pengaturan MySQL di komputer Anda.
 * 3. Cukup tulis konstanta yang memang berbeda dari bawaan.
 *
 * `config.local.php` sengaja diabaikan oleh Git, sehingga password
 * server Anda tidak ikut terunggah ke GitHub.
 *
 * Bila MySQL Anda memakai user `root` tanpa password (bawaan XAMPP dan
 * Laragon), berkas ini tidak perlu dibuat sama sekali.
 *
 * @package PeminjamanAlat
 */

// Contoh: MySQL yang passwordnya diisi.
// define('DB_PASS', 'passwordAndaDiSini');

// Contoh: MySQL yang berjalan di port lain.
// define('DB_PORT', 3307);

// Contoh: nama basis data berbeda.
// define('DB_NAME', 'peminjaman_alat');
