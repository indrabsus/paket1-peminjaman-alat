<?php
/**
 * Komponen header: pembuka dokumen HTML dan navigasi atas.
 *
 * Variabel yang diharapkan dari controller:
 *   string $judul  Judul halaman.
 *
 * @package PeminjamanAlat\Components
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$judulHalaman = $judul ?? 'Dashboard';
?>
<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?> &middot; <?= e(APP_NAME) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg topbar shadow-sm">
    <div class="container-fluid">
        <button class="btn btn-link text-white d-lg-none me-2 p-0" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-label="Buka menu">
            <i class="fa-solid fa-bars fa-lg"></i>
        </button>

        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php?page=dashboard">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <span><?= e(APP_NAME) ?></span>
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <?php if (Auth::check()): ?>
                <span class="d-none d-md-inline"><?= badgeRole(Auth::role()) ?></span>

                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle d-flex align-items-center gap-2"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-circle-user"></i>
                        <span class="d-none d-sm-inline"><?= e(Auth::nama()) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="dropdown-header">
                            <div class="fw-semibold"><?= e(Auth::nama()) ?></div>
                            <div class="small text-muted">@<?= e(Auth::username()) ?></div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="index.php?page=profil">
                                <i class="fa-solid fa-user-pen me-2"></i>Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="index.php?page=logout">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="app-shell">
