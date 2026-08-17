<?php
/**
 * Formulir pengajuan peminjaman.
 *
 * Variabel dari controller: array $alatTersedia, $peminjamList;
 *                           string $tglPinjam, $tglKembali
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Ajukan Peminjaman</h1>
        <p class="subtitle">
            Pengajuan akan diteruskan ke petugas untuk disetujui.
            Batas peminjaman <?= MAKS_HARI_PINJAM ?> hari; keterlambatan dikenakan
            denda <?= rupiah(DENDA_PER_HARI) ?> per hari.
        </p>
    </div>
    <a href="index.php?page=peminjaman" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<?php if (empty($alatTersedia)): ?>
    <div class="alert alert-warning">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>
        Saat ini tidak ada alat yang tersedia untuk dipinjam.
    </div>
<?php else: ?>

    <form method="post" action="index.php?page=peminjaman&aksi=simpanajuan">
        <?= csrfField() ?>

        <div class="row g-3">

            <!-- ---------------- Data pengajuan ---------------- -->
            <div class="col-12 col-xl-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fa-solid fa-toolbox me-2 text-primary"></i>Alat yang Dipinjam
                    </div>

                    <div class="card-body">
                        <div id="baris-alat">
                            <div class="row g-2 align-items-end baris-alat mb-2">
                                <div class="col-8 col-md-9">
                                    <label class="form-label small mb-1">Alat</label>
                                    <select name="id_alat[]" class="form-select" required>
                                        <option value="">-- Pilih Alat --</option>
                                        <?php foreach ($alatTersedia as $a): ?>
                                            <option value="<?= (int) $a['id'] ?>">
                                                <?= e($a['kode_alat']) ?> &middot; <?= e($a['nama_alat']) ?>
                                                (tersedia <?= (int) $a['stok_tersedia'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-3 col-md-2">
                                    <label class="form-label small mb-1">Jumlah</label>
                                    <input type="number" name="jumlah[]" class="form-control"
                                           min="1" value="1" required>
                                </div>

                                <div class="col-1">
                                    <button type="button" class="btn btn-outline-danger hapus-baris w-100"
                                            title="Hapus baris">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="button" id="tambah-baris" class="btn btn-sm btn-outline-primary mt-2">
                            <i class="fa-solid fa-plus me-2"></i>Tambah Alat
                        </button>
                    </div>
                </div>
            </div>

            <!-- ---------------- Detail waktu & keperluan ---------------- -->
            <div class="col-12 col-xl-4">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fa-solid fa-calendar-days me-2 text-primary"></i>Detail Peminjaman
                    </div>

                    <div class="card-body">
                        <?php if (Auth::isAdmin()): ?>
                            <div class="mb-3">
                                <label for="id_user" class="form-label required">Peminjam</label>
                                <select class="form-select" id="id_user" name="id_user" required>
                                    <option value="">-- Pilih Peminjam --</option>
                                    <?php foreach ($peminjamList as $u): ?>
                                        <option value="<?= (int) $u['id'] ?>">
                                            <?= e($u['nama']) ?> (<?= e($u['username']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="tgl_pinjam" class="form-label required">Tanggal Pinjam</label>
                            <input type="date" class="form-control" id="tgl_pinjam" name="tgl_pinjam"
                                   value="<?= e($tglPinjam) ?>"
                                   <?= Auth::isAdmin() ? '' : 'min="' . e($tglPinjam) . '"' ?> required>
                        </div>

                        <div class="mb-3">
                            <label for="tgl_harus_kembali" class="form-label required">Tanggal Kembali</label>
                            <input type="date" class="form-control" id="tgl_harus_kembali"
                                   name="tgl_harus_kembali" value="<?= e($tglKembali) ?>" required>
                            <div class="form-text">
                                Maksimal <?= MAKS_HARI_PINJAM ?> hari sejak tanggal pinjam.
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="keperluan" class="form-label required">Keperluan</label>
                            <textarea class="form-control" id="keperluan" name="keperluan" rows="3"
                                      placeholder="Jelaskan keperluan peminjaman" required></textarea>
                        </div>
                    </div>

                    <div class="card-footer bg-white d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fa-solid fa-paper-plane me-2"></i>Ajukan
                        </button>
                        <a href="index.php?page=peminjaman" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </div>

        </div>
    </form>

<?php endif; ?>
