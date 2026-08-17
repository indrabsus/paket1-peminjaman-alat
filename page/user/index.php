<?php
/**
 * Daftar pengguna (khusus admin).
 *
 * Variabel dari controller: array $daftar; string $cari, $role;
 *                           int $halaman, $totalHal, $total
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Kelola User</h1>
        <p class="subtitle">Tambah, ubah, dan hapus akun pengguna sistem.</p>
    </div>
    <a href="index.php?page=user&aksi=tambah" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-user-plus me-2"></i>Tambah User
    </a>
</div>

<div class="card">

    <!-- ---------------- Filter ---------------- -->
    <div class="card-header">
        <form method="get" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="user">

            <div class="col-12 col-md-5">
                <input type="search" name="cari" class="form-control form-control-sm"
                       placeholder="Cari nama, username, atau email…" value="<?= e($cari) ?>">
            </div>

            <div class="col-8 col-md-4">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua Role</option>
                    <?php foreach ([ROLE_ADMIN => 'Admin', ROLE_PETUGAS => 'Petugas', ROLE_PEMINJAM => 'Peminjam'] as $nilai => $label): ?>
                        <option value="<?= e($nilai) ?>" <?= $role === $nilai ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-4 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
                <a href="index.php?page=user" class="btn btn-sm btn-outline-secondary flex-fill">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- ---------------- Tabel ---------------- -->
    <?php if (empty($daftar)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-users-slash"></i>
            Tidak ada user yang cocok dengan pencarian.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Kontak</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomor = ($halaman - 1) * ITEM_PER_HALAMAN + 1; ?>
                    <?php foreach ($daftar as $u): ?>
                        <tr>
                            <td class="text-muted"><?= $nomor++ ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($u['nama']) ?></div>
                                <?php if ((int) $u['id'] === Auth::id()): ?>
                                    <span class="badge text-bg-light border">Anda</span>
                                <?php endif; ?>
                            </td>
                            <td><code><?= e($u['username']) ?></code></td>
                            <td class="small">
                                <?php if (!empty($u['email'])): ?>
                                    <div><i class="fa-solid fa-envelope text-muted me-1"></i><?= e($u['email']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($u['no_hp'])): ?>
                                    <div><i class="fa-solid fa-phone text-muted me-1"></i><?= e($u['no_hp']) ?></div>
                                <?php endif; ?>
                                <?php if (empty($u['email']) && empty($u['no_hp'])): ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= badgeRole($u['role']) ?></td>
                            <td>
                                <span class="badge text-bg-<?= $u['status'] === 'aktif' ? 'success' : 'secondary' ?>">
                                    <?= e(ucfirst($u['status'])) ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="index.php?page=user&aksi=ubah&id=<?= (int) $u['id'] ?>"
                                   class="btn btn-sm btn-outline-primary" title="Ubah">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <?php if ((int) $u['id'] !== Auth::id()): ?>
                                    <form method="post" action="index.php?page=user&aksi=hapus"
                                          class="d-inline"
                                          data-konfirmasi="Hapus user &quot;<?= e($u['nama']) ?>&quot;? Tindakan ini tidak dapat dibatalkan.">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php require BASE_PATH . '/components/paginasi.php'; ?>
</div>
