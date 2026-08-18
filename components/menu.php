<?php
/**
 * Komponen menu: sidebar navigasi yang isinya menyesuaikan role.
 *
 * @package PeminjamanAlat\Components
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

/**
 * Menyusun daftar menu sesuai role pengguna aktif.
 *
 * ---------------------------------------------------------------------
 * LANGKAH 5 - MENAMPILKAN MODUL DI SIDEBAR
 * ---------------------------------------------------------------------
 * Ini langkah terakhir setelah modul Anda bisa dibuka lewat URL.
 *
 * Struktur satu grup menu:
 *
 *   [
 *       'judul' => 'Nama Grup',
 *       'item'  => [
 *           ['url'  => 'index.php?page=kategori',
 *            'page' => 'kategori',          // dipakai untuk menandai menu aktif
 *            'ikon' => 'fa-tags',           // nama ikon FontAwesome
 *            'teks' => 'Kategori'],
 *       ],
 *   ]
 *
 * Bungkus dengan Auth::isAdmin() bila menu hanya untuk admin,
 * Auth::isPetugas() untuk petugas, atau Auth::isPeminjam() untuk peminjam.
 * Contoh lengkapnya ada di blok yang dikomentari di bawah.
 * ---------------------------------------------------------------------
 *
 * @return array<int, array{judul: string, item: array<int, array{url: string, page: string, ikon: string, teks: string}>}>
 */
function susunMenu(): array
{
    $menu = [];

    // ---------------- Umum (semua role) ----------------
    $menu[] = [
        'judul' => 'Umum',
        'item'  => [
            ['url' => 'index.php?page=dashboard', 'page' => 'dashboard',
             'ikon' => 'fa-gauge-high', 'teks' => 'Dashboard'],
        ],
    ];

    // ---------------- Modul buatan siswa ----------------
    // Hapus tanda komentar di bawah setelah modul Kategori selesai dibuat,
    // lalu tiru polanya untuk modul berikutnya.
    //
    // if (Auth::isAdmin()) {
    //     $menu[] = [
    //         'judul' => 'Master Data',
    //         'item'  => [
    //             ['url' => 'index.php?page=kategori', 'page' => 'kategori',
    //              'ikon' => 'fa-tags',    'teks' => 'Kategori'],
    //             ['url' => 'index.php?page=alat',     'page' => 'alat',
    //              'ikon' => 'fa-toolbox', 'teks' => 'Data Alat'],
    //         ],
    //     ];
    // }

    return $menu;
}

$daftarMenu = susunMenu();
?>

<!-- Sidebar untuk layar besar -->
<aside class="sidebar d-none d-lg-flex flex-column">
    <?php foreach ($daftarMenu as $grup): ?>
        <div class="sidebar-group">
            <div class="sidebar-title"><?= e($grup['judul']) ?></div>
            <?php foreach ($grup['item'] as $item): ?>
                <a class="sidebar-link<?= menuAktif($item['page']) ?>" href="<?= e($item['url']) ?>">
                    <i class="fa-solid <?= e($item['ikon']) ?>"></i>
                    <span><?= e($item['teks']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <div class="sidebar-footer mt-auto">
        <div class="small text-white-50">
            <?= e(APP_NAME) ?> v<?= e(APP_VERSION) ?>
        </div>
    </div>
</aside>

<!-- Sidebar versi offcanvas untuk layar kecil -->
<div class="offcanvas offcanvas-start sidebar-offcanvas" tabindex="-1" id="sidebarMobile">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title text-white">
            <i class="fa-solid fa-screwdriver-wrench me-2"></i><?= e(APP_NAME) ?>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <?php foreach ($daftarMenu as $grup): ?>
            <div class="sidebar-group">
                <div class="sidebar-title"><?= e($grup['judul']) ?></div>
                <?php foreach ($grup['item'] as $item): ?>
                    <a class="sidebar-link<?= menuAktif($item['page']) ?>" href="<?= e($item['url']) ?>">
                        <i class="fa-solid <?= e($item['ikon']) ?>"></i>
                        <span><?= e($item['teks']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<main class="content">
    <?= Flash::render() ?>
