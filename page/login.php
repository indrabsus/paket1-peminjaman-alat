<?php
/**
 * Halaman login (tanpa layout).
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &middot; <?= e(APP_NAME) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-9 col-md-7 col-lg-5 col-xl-4">

            <div class="card login-card">
                <div class="card-body p-4 p-sm-5">

                    <div class="text-center mb-4">
                        <div class="login-brand">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <h1 class="h4 fw-bold mb-1"><?= e(APP_NAME) ?></h1>
                        <p class="text-muted small mb-0"><?= e(APP_LONGNAME) ?></p>
                    </div>

                    <?= Flash::render() ?>

                    <form method="post" action="index.php?page=proseslogin" autocomplete="off">
                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-user text-muted"></i>
                                </span>
                                <input type="text" class="form-control" id="username" name="username"
                                       placeholder="Masukkan username" required autofocus
                                       value="<?= e($_COOKIE['last_user'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-lock text-muted"></i>
                                </span>
                                <input type="password" class="form-control" id="password"
                                       name="password" placeholder="Masukkan password" required>
                                <button class="btn btn-outline-secondary" type="button" id="lihat-sandi"
                                        aria-label="Tampilkan password">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk
                        </button>
                    </form>

                    <div class="akun-demo mt-4 p-3">
                        <div class="fw-semibold text-secondary mb-2">
                            <i class="fa-solid fa-circle-info me-1"></i>Akun Demo
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Admin</span><code>admin / admin123</code>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Petugas</span><code>petugas / petugas123</code>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Peminjam</span><code>peminjam / peminjam123</code>
                        </div>
                    </div>

                </div>
            </div>

            <p class="text-center text-white-50 small mt-3 mb-0">
                &copy; <?= date('Y') ?> <?= e(APP_NAME) ?> v<?= e(APP_VERSION) ?>
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Tombol untuk menampilkan atau menyembunyikan password.
    document.getElementById('lihat-sandi').addEventListener('click', function () {
        var sandi = document.getElementById('password');
        var ikon  = this.querySelector('i');
        var tampil = sandi.type === 'password';

        sandi.type = tampil ? 'text' : 'password';
        ikon.classList.toggle('fa-eye', !tampil);
        ikon.classList.toggle('fa-eye-slash', tampil);
    });
</script>
</body>
</html>
