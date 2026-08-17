<?php
/**
 * Formulir tambah/ubah pengguna.
 *
 * Variabel dari controller: array|null $user
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$ubahan  = $user !== null;
$diriSendiri = $ubahan && (int) $user['id'] === Auth::id();
?>

<div class="page-head">
    <div>
        <h1><?= $ubahan ? 'Ubah User' : 'Tambah User' ?></h1>
        <p class="subtitle">
            <?= $ubahan
                ? 'Perbarui data akun ' . e($user['username']) . '.'
                : 'Isi data akun baru. Password minimal 6 karakter.' ?>
        </p>
    </div>
    <a href="index.php?page=user" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-12 col-xl-8">
        <div class="card">
            <form method="post" action="index.php?page=user&aksi=simpan" autocomplete="off">
                <?= csrfField() ?>
                <?php if ($ubahan): ?>
                    <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                <?php endif; ?>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12 col-md-6">
                            <label for="username" class="form-label required">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                   value="<?= e($user['username'] ?? '') ?>"
                                   pattern="[A-Za-z0-9_]{3,50}" required>
                            <div class="form-text">3-50 karakter: huruf, angka, dan garis bawah.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nama" class="form-label required">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                   value="<?= e($user['nama'] ?? '') ?>" required>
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

                        <div class="col-12 col-md-6">
                            <label for="role" class="form-label required">Role</label>
                            <select class="form-select" id="role" name="role" required
                                    <?= $diriSendiri ? 'disabled' : '' ?>>
                                <?php foreach ([ROLE_ADMIN => 'Admin', ROLE_PETUGAS => 'Petugas', ROLE_PEMINJAM => 'Peminjam'] as $nilai => $label): ?>
                                    <option value="<?= e($nilai) ?>"
                                        <?= ($user['role'] ?? ROLE_PEMINJAM) === $nilai ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($diriSendiri): ?>
                                <input type="hidden" name="role" value="<?= e($user['role']) ?>">
                                <div class="form-text text-warning">
                                    Role akun sendiri tidak dapat diubah.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label required">Status</label>
                            <select class="form-select" id="status" name="status" required
                                    <?= $diriSendiri ? 'disabled' : '' ?>>
                                <option value="aktif"    <?= ($user['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= ($user['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                            <?php if ($diriSendiri): ?>
                                <input type="hidden" name="status" value="aktif">
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <hr class="my-1">
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label <?= $ubahan ? '' : 'required' ?>">
                                Password
                            </label>
                            <input type="password" class="form-control" id="password" name="password"
                                   minlength="6" <?= $ubahan ? '' : 'required' ?>>
                            <div class="form-text">
                                <?= $ubahan
                                    ? 'Kosongkan bila tidak ingin mengganti password.'
                                    : 'Minimal 6 karakter.' ?>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-white d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan
                    </button>
                    <a href="index.php?page=user" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
