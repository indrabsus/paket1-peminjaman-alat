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
 * @return array<int, array{judul: string, item: array<int, array{url: string, page: string, ikon: string, teks: string}>}>
 */
function susunMenu(): array
{
    $menu = [];

    // ---------------- Umum ----------------
    $menu[] = [
        'judul' => 'Umum',
        'item'  => [
            ['url' => 'index.php?page=dashboard', 'page' => 'dashboard',
             'ikon' => 'fa-gauge-high', 'teks' => 'Dashboard'],
        ],
    ];

    if (Auth::isAdmin()) {
        $menu[] = [
            'judul' => 'Master Data',
            'item'  => [
                ['url' => 'index.php?page=user',     'page' => 'user',
                 'ikon' => 'fa-users',        'teks' => 'Kelola User'],
                ['url' => 'index.php?page=kategori', 'page' => 'kategori',
                 'ikon' => 'fa-tags',         'teks' => 'Kategori'],
                ['url' => 'index.php?page=alat',     'page' => 'alat',
                 'ikon' => 'fa-toolbox',      'teks' => 'Data Alat'],
            ],
        ];

        $menu[] = [
            'judul' => 'Transaksi',
            'item'  => [
                ['url' => 'index.php?page=peminjaman',   'page' => 'peminjaman',
                 'ikon' => 'fa-hand-holding-hand', 'teks' => 'Peminjaman'],
                ['url' => 'index.php?page=pengembalian', 'page' => 'pengembalian',
                 'ikon' => 'fa-rotate-left',       'teks' => 'Pengembalian'],
            ],
        ];

        $menu[] = [
            'judul' => 'Sistem',
            'item'  => [
                ['url' => 'index.php?page=laporan', 'page' => 'laporan',
                 'ikon' => 'fa-file-lines',   'teks' => 'Laporan'],
                ['url' => 'index.php?page=log',     'page' => 'log',
                 'ikon' => 'fa-clock-rotate-left', 'teks' => 'Log Aktifitas'],
            ],
        ];
    }

    if (Auth::isPetugas()) {
        $menu[] = [
            'judul' => 'Pelayanan',
            'item'  => [
                ['url' => 'index.php?page=peminjaman&aksi=persetujuan', 'page' => 'peminjaman',
                 'ikon' => 'fa-clipboard-check', 'teks' => 'Persetujuan'],
                ['url' => 'index.php?page=pengembalian&aksi=proses',    'page' => 'pengembalian',
                 'ikon' => 'fa-rotate-left',     'teks' => 'Proses Pengembalian'],
            ],
        ];

        $menu[] = [
            'judul' => 'Data',
            'item'  => [
                ['url' => 'index.php?page=alat',       'page' => 'alat',
                 'ikon' => 'fa-toolbox',           'teks' => 'Daftar Alat'],
                ['url' => 'index.php?page=peminjaman', 'page' => 'peminjaman',
                 'ikon' => 'fa-hand-holding-hand', 'teks' => 'Data Peminjaman'],
                ['url' => 'index.php?page=laporan',    'page' => 'laporan',
                 'ikon' => 'fa-file-lines',        'teks' => 'Laporan'],
            ],
        ];
    }

    if (Auth::isPeminjam()) {
        $menu[] = [
            'judul' => 'Peminjaman',
            'item'  => [
                ['url' => 'index.php?page=alat',                     'page' => 'alat',
                 'ikon' => 'fa-toolbox',           'teks' => 'Daftar Alat'],
                ['url' => 'index.php?page=peminjaman&aksi=ajukan',   'page' => 'peminjaman',
                 'ikon' => 'fa-square-plus',       'teks' => 'Ajukan Peminjaman'],
                ['url' => 'index.php?page=peminjaman',               'page' => 'peminjaman',
                 'ikon' => 'fa-hand-holding-hand', 'teks' => 'Peminjaman Saya'],
                ['url' => 'index.php?page=pengembalian&aksi=proses', 'page' => 'pengembalian',
                 'ikon' => 'fa-rotate-left',       'teks' => 'Kembalikan Alat'],
            ],
        ];
    }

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
