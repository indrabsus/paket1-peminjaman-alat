<?php
/**
 * Halaman profil pengguna aktif.
 *
 * Variabel dari controller: array $user
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Profil Saya</h1>
        <p class="subtitle">Perbarui data diri dan ganti password akun Anda.</p>
    </div>
</div>

<div class="row g-3">

    <!-- ---------------- Ringkasan akun ---------------- -->
    <div class="col-12 col-lg-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="login-brand mb-3">
                    <i class="fa-solid fa-user"></i>
                </div>

                <h5 class="fw-bold mb-1"><?= e($user['nama']) ?></h5>
                <div class="text-muted small mb-2">@<?= e($user['username']) ?></div>
                <?= badgeRole($user['role']) ?>

                <hr>

                <dl class="row small text-start mb-0">
                    <dt class="col-5 text-muted fw-normal">Status</dt>
                    <dd class="col-7">
                        <span class="badge text-bg-<?= $user['status'] === 'aktif' ? 'success' : 'secondary' ?>">
                            <?= e(ucfirst($user['status'])) ?>
                        </span>
                    </dd>

                    <dt class="col-5 text-muted fw-normal">Terdaftar</dt>
                    <dd class="col-7"><?= tanggalIndo($user['created_at']) ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <!-- ---------------- Formulir ---------------- -->
    <div class="col-12 col-lg-8">
        <div class="card">
            <form method="post" action="index.php?page=profil&aksi=simpan" autocomplete="off">
                <?= csrfField() ?>

                <div class="card-header">
                    <i class="fa-solid fa-user-pen me-2 text-primary"></i>Data Diri
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12 col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username"
                                   value="<?= e($user['username']) ?>" disabled>
                            <div class="form-text">Username tidak dapat diubah sendiri.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nama" class="form-label required">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                   value="<?= e($user['nama']) ?>" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= e($user['email'] ?? '') ?>">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp"
                                   value="<?= e($user['no_hp'] ?? '') ?>">
                        </div>

                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat"
                                      rows="2"><?= e($user['alamat'] ?? '') ?></textarea>
                        </div>

                    </div>
                </div>

                <div class="card-header border-top">
                    <i class="fa-solid fa-key me-2 text-warning"></i>Ganti Password
                    <span class="text-muted fw-normal small ms-1">(opsional)</span>
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12 col-md-4">
                            <label for="password_lama" class="form-label">Password Lama</label>
                            <input type="password" class="form-control" id="password_lama"
                                   name="password_lama">
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="password_baru" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="password_baru"
                                   name="password_baru" minlength="6">
                            <div class="form-text">Minimal 6 karakter.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="konfirmasi_password" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="konfirmasi_password"
                                   name="konfirmasi_password" minlength="6">
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-white">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
