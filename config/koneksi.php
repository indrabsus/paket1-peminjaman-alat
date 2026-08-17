<?php
/**
 * Titik masuk koneksi basis data.
 *
 * Berkas ini sengaja dipisah dari Core/Database.php agar struktur folder
 * tetap familiar, namun implementasinya sepenuhnya OOP (lihat kelas Database).
 *
 * @package PeminjamanAlat
 */

require_once __DIR__ . '/config.php';
require_once BASE_PATH . '/Core/Database.php';

/**
 * Shortcut untuk mengambil instance koneksi (Singleton).
 *
 * @return Database
 */
function koneksi(): Database
{
    return Database::getInstance();
}
