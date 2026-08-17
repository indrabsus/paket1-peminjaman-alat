<?php
/**
 * Kelas PengembalianController
 *
 * Menangani pengembalian alat dan perhitungan denda.
 *   - Peminjam : mengembalikan alat yang dipinjamnya
 *   - Petugas  : memantau dan memproses pengembalian
 *   - Admin    : CRUD penuh atas data pengembalian
 *
 * @package PeminjamanAlat\Controllers
 */
class PengembalianController extends Controller
{
    private PengembalianModel $pengembalianModel;
    private PeminjamanModel   $peminjamanModel;
    private LogModel          $logModel;

    public function __construct()
    {
        $this->wajibLogin();

        $this->pengembalianModel = new PengembalianModel();
        $this->peminjamanModel   = new PeminjamanModel();
        $this->logModel          = new LogModel();
    }

    /**
     * Daftar pengembalian. Peminjam hanya melihat miliknya sendiri.
     *
     * @return void
     */
    public function index(): void
    {
        $halaman = max(1, (int) $this->get('hal', 1));
        $offset  = ($halaman - 1) * ITEM_PER_HALAMAN;

        $filter = [
            'cari'        => (string) $this->get('cari'),
            'dari'        => (string) $this->get('dari'),
            'sampai'      => (string) $this->get('sampai'),
            'hanya_denda' => $this->get('denda') === '1',
        ];

        if (Auth::isPeminjam()) {
            $filter['id_user'] = Auth::id();
        }

        $total = $this->pengembalianModel->hitungCari($filter);

        $this->view('pengembalian/index', [
            'judul'    => 'Data Pengembalian',
            'daftar'   => $this->pengembalianModel->cari($filter, ITEM_PER_HALAMAN, $offset),
            'filter'   => $filter,
            'halaman'  => $halaman,
            'totalHal' => (int) ceil($total / ITEM_PER_HALAMAN),
            'total'    => $total,
        ]);
    }

    /**
     * Daftar peminjaman aktif yang siap dikembalikan.
     *
     * @return void
     */
    public function proses(): void
    {
        // Peminjam boleh mengembalikan alatnya sendiri (fitur "Mengembalikan alat").
        $idUser = Auth::isPeminjam() ? Auth::id() : 0;

        $this->view('pengembalian/proses', [
            'judul'  => 'Proses Pengembalian',
            'daftar' => $this->pengembalianModel->siapDikembalikan($idUser),
            'hariIni'=> date('Y-m-d'),
        ]);
    }

    /**
     * Formulir pengembalian untuk satu peminjaman.
     *
     * @return void
     */
    public function form(): void
    {
        $idPeminjaman = (int) $this->get('id');
        $peminjaman   = $this->peminjamanModel->detail($idPeminjaman);

        if ($peminjaman === null) {
            Flash::gagal('Data peminjaman tidak ditemukan.');
            $this->redirect('index.php?page=pengembalian&aksi=proses');
        }

        if ($peminjaman['status'] !== 'disetujui') {
            Flash::gagal('Hanya peminjaman berstatus disetujui yang dapat dikembalikan.');
            $this->redirect('index.php?page=pengembalian&aksi=proses');
        }

        if (Auth::isPeminjam() && (int) $peminjaman['id_user'] !== Auth::id()) {
            $this->error403();
        }

        $hariIni = date('Y-m-d');

        $this->view('pengembalian/form', [
            'judul'      => 'Form Pengembalian',
            'peminjaman' => $peminjaman,
            'detailAlat' => $this->peminjamanModel->detailAlat($idPeminjaman),
            'hariIni'    => $hariIni,
            // Simulasi denda memakai FUNCTION fn_hitung_denda di basis data.
            'simulasi'   => $this->pengembalianModel->simulasiDenda(
                $peminjaman['tgl_harus_kembali'], $hariIni
            ),
        ]);
    }

    /**
     * Menyimpan pengembalian.
     *
     * Input  : id peminjaman, tanggal kembali, kondisi alat, catatan.
     * Proses : STORED PROCEDURE sp_proses_pengembalian menghitung
     *          keterlambatan dan denda (FUNCTION fn_hitung_denda),
     *          menyimpan record, dan menutup peminjaman dalam satu
     *          transaksi. TRIGGER mengembalikan stok alat.
     * Output : redirect ke daftar pengembalian dengan pesan hasil.
     *
     * @return void
     */
    public function simpan(): void
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?page=pengembalian');
        }

        $this->wajibCsrf('index.php?page=pengembalian&aksi=proses');

        $idPeminjaman = (int) $this->post('id_peminjaman');
        $tglKembali   = (string) $this->post('tgl_kembali', date('Y-m-d'));
        $kondisi      = (string) $this->post('kondisi_alat', 'baik');
        $catatan      = (string) $this->post('catatan');

        $peminjaman = $this->peminjamanModel->find($idPeminjaman);

        if ($peminjaman === null) {
            Flash::gagal('Data peminjaman tidak ditemukan.');
            $this->redirect('index.php?page=pengembalian&aksi=proses');
        }

        if (Auth::isPeminjam() && (int) $peminjaman['id_user'] !== Auth::id()) {
            $this->error403();
        }

        if (!in_array($kondisi, ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'], true)) {
            Flash::gagal('Kondisi alat tidak valid.');
            $this->redirect('index.php?page=pengembalian&aksi=form&id=' . $idPeminjaman);
        }

        if ($tglKembali < $peminjaman['tgl_pinjam']) {
            Flash::gagal('Tanggal kembali tidak boleh sebelum tanggal pinjam.');
            $this->redirect('index.php?page=pengembalian&aksi=form&id=' . $idPeminjaman);
        }

        $hasil = $this->pengembalianModel->proses(
            $idPeminjaman, Auth::id(), $tglKembali, $kondisi, $catatan
        );

        if (stripos($hasil['pesan'], 'berhasil') === false) {
            Flash::gagal($hasil['pesan']);
            $this->redirect('index.php?page=pengembalian&aksi=form&id=' . $idPeminjaman);
        }

        Flash::sukses($hasil['pesan']);
        $this->redirect('index.php?page=pengembalian');
    }

    /**
     * Rincian satu pengembalian.
     *
     * @return void
     */
    public function detail(): void
    {
        $id           = (int) $this->get('id');
        $pengembalian = $this->pengembalianModel->detail($id);

        if ($pengembalian === null) {
            Flash::gagal('Data pengembalian tidak ditemukan.');
            $this->redirect('index.php?page=pengembalian');
        }

        if (Auth::isPeminjam() && (int) $pengembalian['id_user'] !== Auth::id()) {
            $this->error403();
        }

        $this->view('pengembalian/detail', [
            'judul'        => 'Detail Pengembalian',
            'pengembalian' => $pengembalian,
            'detailAlat'   => $this->peminjamanModel->detailAlat((int) $pengembalian['id_peminjaman']),
        ]);
    }

    /**
     * Mengubah catatan dan kondisi pengembalian (khusus admin).
     *
     * @return void
     */
    public function ubah(): void
    {
        $this->wajibRole(ROLE_ADMIN);

        if (!$this->isPost()) {
            $this->redirect('index.php?page=pengembalian');
        }

        $this->wajibCsrf('index.php?page=pengembalian');

        $id      = (int) $this->post('id');
        $kondisi = (string) $this->post('kondisi_alat');
        $catatan = (string) $this->post('catatan');

        if ($this->pengembalianModel->find($id) === null) {
            Flash::gagal('Data pengembalian tidak ditemukan.');
            $this->redirect('index.php?page=pengembalian');
        }

        if (!in_array($kondisi, ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'], true)) {
            Flash::gagal('Kondisi alat tidak valid.');
            $this->redirect('index.php?page=pengembalian');
        }

        $this->pengembalianModel->update($id, [
            'kondisi_alat' => $kondisi,
            'catatan'      => $catatan,
        ]);

        $this->logModel->catat('pengembalian', 'ubah', "Mengubah data pengembalian #{$id}");

        Flash::sukses('Data pengembalian berhasil diperbarui.');
        $this->redirect('index.php?page=pengembalian&aksi=detail&id=' . $id);
    }

    /**
     * Menghapus data pengembalian (khusus admin).
     *
     * Peminjaman terkait dikembalikan ke status disetujui agar dapat
     * diproses ulang.
     *
     * @return void
     */
    public function hapus(): void
    {
        $this->wajibRole(ROLE_ADMIN);

        if (!$this->isPost()) {
            $this->redirect('index.php?page=pengembalian');
        }

        $this->wajibCsrf('index.php?page=pengembalian');

        $id           = (int) $this->post('id');
        $pengembalian = $this->pengembalianModel->find($id);

        if ($pengembalian === null) {
            Flash::gagal('Data pengembalian tidak ditemukan.');
            $this->redirect('index.php?page=pengembalian');
        }

        $this->pengembalianModel->delete($id);
        $this->logModel->catat('pengembalian', 'hapus', "Menghapus data pengembalian #{$id}");

        Flash::sukses('Data pengembalian berhasil dihapus.');
        $this->redirect('index.php?page=pengembalian');
    }
}
