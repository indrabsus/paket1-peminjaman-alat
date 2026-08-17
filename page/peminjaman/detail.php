<?php
/**
 * Rincian satu peminjaman beserta daftar alat dan aksi persetujuan.
 *
 * Variabel dari controller: array $peminjaman, $detailAlat
 *
 * @package PeminjamanAlat\Page
 */

if (!defined('APP_NAME')) {
    exit('Akses langsung tidak diizinkan.');
}

$p           = $peminjaman;
$bisaProses  = $p['status'] === 'diajukan' && Auth::hasRole(ROLE_PETUGAS, ROLE_ADMIN);
$bisaKembali = $p['status'] === 'disetujui'
    && (Auth::hasRole(ROLE_PETUGAS, ROLE_ADMIN)
        || (Auth::isPeminjam() && (int) $p['id_user'] === Auth::id()));
?>

<div class="page-head">
    <div>
        <h1>Detail Peminjaman</h1>
        <p class="subtitle">
            <code><?= e($p['kode_peminjaman']) ?></code> &middot; <?= badgeStatus($p['status']) ?>
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="index.php?page=peminjaman" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali
        </a>

        <?php if ($bisaKembali): ?>
            <a href="index.php?page=pengembalian&aksi=form&id=<?= (int) $p['id'] ?>"
               class="btn btn-success btn-sm">
                <i class="fa-solid fa-rotate-left me-2"></i>Proses Pengembalian
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">

    <!-- ---------------- Informasi peminjaman ---------------- -->
    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <i class="fa-solid fa-circle-info me-2 text-primary"></i>Informasi Peminjaman
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted fw-normal">Kode</dt>
                    <dd class="col-sm-8"><code><?= e($p['kode_peminjaman']) ?></code></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Peminjam</dt>
                    <dd class="col-sm-8">
                        <?= e($p['nama_peminjam']) ?>
                        <span class="text-muted small">(@<?= e($p['username_peminjam']) ?>)</span>
                    </dd>

                    <dt class="col-sm-4 text-muted fw-normal">Tanggal Pinjam</dt>
                    <dd class="col-sm-8"><?= tanggalIndo($p['tgl_pinjam']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Jatuh Tempo</dt>
                    <dd class="col-sm-8">
                        <?= tanggalIndo($p['tgl_harus_kembali']) ?>
                        <?php if ($p['status'] === 'disetujui'): ?>
                            <?php $sisa = sisaHari($p['tgl_harus_kembali']); ?>
                            <span class="badge text-bg-<?= $sisa < 0 ? 'danger' : 'light border' ?> ms-1">
                                <?= $sisa < 0 ? 'Telat ' . abs($sisa) . ' hari' : 'Sisa ' . $sisa . ' hari' ?>
                            </span>
                        <?php endif; ?>
                    </dd>

                    <dt class="col-sm-4 text-muted fw-normal">Status</dt>
                    <dd class="col-sm-8"><?= badgeStatus($p['status']) ?></dd>

                    <dt class="col-sm-4 text-muted fw-normal">Keperluan</dt>
                    <dd class="col-sm-8"><?= nl2br(e($p['keperluan'] ?: '-')) ?></dd>

                    <?php if (!empty($p['nama_petugas'])): ?>
                        <dt class="col-sm-4 text-muted fw-normal">Diproses oleh</dt>
                        <dd class="col-sm-8">
                            <?= e($p['nama_petugas']) ?>
                            <div class="small text-muted"><?= tanggalIndo($p['tgl_approve'], true) ?></div>
                        </dd>
                    <?php endif; ?>

                    <?php if (!empty($p['catatan'])): ?>
                        <dt class="col-sm-4 text-muted fw-normal">Catatan</dt>
                        <dd class="col-sm-8"><?= nl2br(e($p['catatan'])) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>
    </div>

    <!-- ---------------- Panel aksi / ringkasan pengembalian ---------------- -->
    <div class="col-12 col-lg-5">
        <?php if ($bisaProses): ?>
            <div class="card h-100">
                <div class="card-header">
                    <i class="fa-solid fa-clipboard-check me-2 text-warning"></i>Persetujuan
                </div>
                <div class="card-body">
                    <form method="post" action="index.php?page=peminjaman&aksi=setujui">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3"
                                      placeholder="Catatan untuk peminjam (opsional)"></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="keputusan" value="setuju"
                                    class="btn btn-success">
                                <i class="fa-solid fa-check me-2"></i>Setujui
                            </button>
                            <button type="submit" name="keputusan" value="tolak"
                                    class="btn btn-outline-danger">
                                <i class="fa-solid fa-xmark me-2"></i>Tolak
                            </button>
                        </div>

                        <p class="form-text mt-3 mb-0">
                            Bila ditolak, stok alat dikembalikan otomatis oleh sistem.
                        </p>
                    </form>
                </div>
            </div>

        <?php elseif ($p['status'] === 'selesai'): ?>
            <div class="card h-100">
                <div class="card-header">
                    <i class="fa-solid fa-flag-checkered me-2 text-success"></i>Ringkasan Pengembalian
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-6 text-muted fw-normal">Tanggal Kembali</dt>
                        <dd class="col-6 text-end"><?= tanggalIndo($p['tgl_kembali']) ?></dd>

                        <dt class="col-6 text-muted fw-normal">Keterlambatan</dt>
                        <dd class="col-6 text-end">
                            <?php $telat = (int) ($p['terlambat_hari'] ?? 0); ?>
                            <span class="badge text-bg-<?= $telat > 0 ? 'danger' : 'success' ?>">
                                <?= $telat ?> hari
                            </span>
                        </dd>

                        <dt class="col-6 text-muted fw-normal">Denda</dt>
                        <dd class="col-6 text-end fw-bold <?= (float) ($p['denda'] ?? 0) > 0 ? 'text-danger' : '' ?>">
                            <?= rupiah($p['denda'] ?? 0) ?>
                        </dd>
                    </dl>
                </div>
            </div>

        <?php else: ?>
            <div class="card h-100">
                <div class="card-header">
                    <i class="fa-solid fa-circle-info me-2 text-secondary"></i>Status
                </div>
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <div class="mb-2"><?= badgeStatus($p['status']) ?></div>
                    <p class="text-muted small mb-0">
                        <?php
                        echo match ($p['status']) {
                            'diajukan'  => 'Pengajuan sedang menunggu persetujuan petugas.',
                            'disetujui' => 'Alat sedang dipinjam. Kembalikan sebelum jatuh tempo.',
                            'ditolak'   => 'Pengajuan ditolak. Stok alat telah dikembalikan.',
                            default     => '',
                        };
                        ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ---------------- Daftar alat ---------------- -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fa-solid fa-toolbox me-2 text-primary"></i>Daftar Alat
                <span class="badge text-bg-light border ms-1"><?= count($detailAlat) ?> jenis</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width:50px">#</th>
                            <th>Kode</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Dikembalikan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detailAlat as $i => $d): ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td><code><?= e($d['kode_alat']) ?></code></td>
                                <td>
                                    <div class="fw-semibold"><?= e($d['nama_alat']) ?></div>
                                    <?php if (!empty($d['merk'])): ?>
                                        <div class="small text-muted"><?= e($d['merk']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge text-bg-light border"><?= e($d['nama_kategori']) ?></span></td>
                                <td class="text-center fw-semibold"><?= (int) $d['jumlah'] ?></td>
                                <td class="text-center">
                                    <?php $kembali = (int) $d['jumlah_kembali']; ?>
                                    <span class="badge text-bg-<?= $kembali >= (int) $d['jumlah'] ? 'success' : 'secondary' ?>">
                                        <?= $kembali ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
