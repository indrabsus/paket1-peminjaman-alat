<?php
/**
 * Halaman kerja petugas: daftar pengajuan yang menunggu persetujuan.
 *
 * Variabel dari controller: array $daftar
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}
?>

<div class="page-head">
    <div>
        <h1>Persetujuan Peminjaman</h1>
        <p class="subtitle">
            Pengajuan yang belum diproses. Menolak pengajuan akan mengembalikan stok alat.
        </p>
    </div>
    <a href="index.php?page=peminjaman" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-list me-2"></i>Semua Peminjaman
    </a>
</div>

<?php if (empty($daftar)): ?>
    <div class="card">
        <div class="empty-state">
            <i class="fa-solid fa-circle-check"></i>
            Tidak ada pengajuan yang menunggu persetujuan.
        </div>
    </div>
<?php else: ?>

    <div class="row g-3">
        <?php foreach ($daftar as $p): ?>
            <div class="col-12 col-lg-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <code><?= e($p['kode_peminjaman']) ?></code>
                        <span class="badge text-bg-light border">
                            <?= (int) $p['total_alat'] ?> alat
                        </span>
                    </div>

                    <div class="card-body">
                        <dl class="row mb-3 small">
                            <dt class="col-5 text-muted fw-normal">Peminjam</dt>
                            <dd class="col-7 fw-semibold mb-1"><?= e($p['nama_peminjam']) ?></dd>

                            <dt class="col-5 text-muted fw-normal">Tanggal Pinjam</dt>
                            <dd class="col-7 mb-1"><?= tanggalIndo($p['tgl_pinjam']) ?></dd>

                            <dt class="col-5 text-muted fw-normal">Jatuh Tempo</dt>
                            <dd class="col-7 mb-1"><?= tanggalIndo($p['tgl_harus_kembali']) ?></dd>

                            <dt class="col-5 text-muted fw-normal">Keperluan</dt>
                            <dd class="col-7 mb-0"><?= e(potong($p['keperluan'], 80)) ?></dd>
                        </dl>

                        <form method="post" action="index.php?page=peminjaman&aksi=setujui">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">

                            <input type="text" name="catatan" class="form-control form-control-sm mb-2"
                                   placeholder="Catatan (opsional)">

                            <div class="d-flex gap-2">
                                <button type="submit" name="keputusan" value="setuju"
                                        class="btn btn-sm btn-success flex-fill">
                                    <i class="fa-solid fa-check me-1"></i>Setujui
                                </button>
                                <button type="submit" name="keputusan" value="tolak"
                                        class="btn btn-sm btn-outline-danger flex-fill">
                                    <i class="fa-solid fa-xmark me-1"></i>Tolak
                                </button>
                                <a href="index.php?page=peminjaman&aksi=detail&id=<?= (int) $p['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>
