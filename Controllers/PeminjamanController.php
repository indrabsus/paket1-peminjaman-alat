<?php
/**
 * Kelas PeminjamanController
 *
 * Mengatur seluruh alur peminjaman:
 *   - Peminjam : mengajukan peminjaman dan melihat riwayatnya sendiri
 *   - Petugas  : menyetujui atau menolak pengajuan
 *   - Admin    : CRUD penuh atas data peminjaman
 *
 * @package PeminjamanAlat\Controllers
 */
class PeminjamanController extends Controller
{
    private PeminjamanModel $peminjamanModel;
    private AlatModel       $alatModel;
    private UserModel       $userModel;
    private LogModel        $logModel;

    public function __construct()
    {
        $this->wajibLogin();

        $this->peminjamanModel = new PeminjamanModel();
        $this->alatModel       = new AlatModel();
        $this->userModel       = new UserModel();
        $this->logModel        = new LogModel();
    }

    /**
     * Daftar peminjaman. Peminjam hanya melihat datanya sendiri.
     *
     * @return void
     */
    public function index(): void
    {
        $halaman = max(1, (int) $this->get('hal', 1));
        $offset  = ($halaman - 1) * ITEM_PER_HALAMAN;

        $filter = [
            'status' => (string) $this->get('status'),
            'cari'   => (string) $this->get('cari'),
            'dari'   => (string) $this->get('dari'),
            'sampai' => (string) $this->get('sampai'),
        ];

        // Pembatasan data berdasarkan privilege.
        if (Auth::isPeminjam()) {
            $filter['id_user'] = Auth::id();
        }

        $total = $this->peminjamanModel->hitungCari($filter);

        $this->view('peminjaman/index', [
            'judul'    => Auth::isPeminjam() ? 'Peminjaman Saya' : 'Data Peminjaman',
            'daftar'   => $this->peminjamanModel->cari($filter, ITEM_PER_HALAMAN, $offset),
            'filter'   => $filter,
            'halaman'  => $halaman,
            'totalHal' => (int) ceil($total / ITEM_PER_HALAMAN),
            'total'    => $total,
        ]);
    }

    /**
     * Rincian satu peminjaman beserta daftar alatnya.
     *
     * @return void
     */
    public function detail(): void
    {
        $id         = (int) $this->get('id');
        $peminjaman = $this->peminjamanModel->detail($id);

        if ($peminjaman === null) {
            Flash::gagal('Data peminjaman tidak ditemukan.');
            $this->redirect('index.php?page=peminjaman');
        }

        // Peminjam tidak boleh mengintip peminjaman milik orang lain.
        if (Auth::isPeminjam() && (int) $peminjaman['id_user'] !== Auth::id()) {
            $this->error403();
        }

        $this->view('peminjaman/detail', [
            'judul'      => 'Detail Peminjaman',
            'peminjaman' => $peminjaman,
            'detailAlat' => $this->peminjamanModel->detailAlat($id),
        ]);
    }

    /**
     * Formulir pengajuan peminjaman.
     *
     * @return void
     */
    public function ajukan(): void
    {
        $this->wajibRole(ROLE_PEMINJAM, ROLE_ADMIN);

        $this->view('peminjaman/form', [
            'judul'        => 'Ajukan Peminjaman',
            'alatTersedia' => $this->alatModel->cari('', 0, true, 200, 0),
            'peminjamList' => Auth::isAdmin() ? $this->userModel->daftarPeminjam() : [],
            'tglPinjam'    => date('Y-m-d'),
            'tglKembali'   => date('Y-m-d', strtotime('+' . MAKS_HARI_PINJAM . ' days')),
        ]);
    }

    /**
     * Menyimpan pengajuan peminjaman.
     *
     * Input  : id alat + jumlah (bisa lebih dari satu baris), tanggal
     *          pinjam, tanggal kembali, keperluan.
     * Proses : validasi tanggal -> rangkum item -> PeminjamanModel::
     *          ajukanBanyak() yang menjalankan transaksi COMMIT/ROLLBACK.
     * Output : redirect ke detail peminjaman bila sukses.
     *
     * @return void
     */
    public function simpanAjuan(): void
    {
        $this->wajibRole(ROLE_PEMINJAM, ROLE_ADMIN);

        if (!$this->isPost()) {
            $this->redirect('index.php?page=peminjaman');
        }

        $this->wajibCsrf('index.php?page=peminjaman&aksi=ajukan');

        $kembali    = 'index.php?page=peminjaman&aksi=ajukan';
        $tglPinjam  = (string) $this->post('tgl_pinjam');
        $tglKembali = (string) $this->post('tgl_harus_kembali');
        $keperluan  = (string) $this->post('keperluan');

        // Admin boleh mengajukan atas nama peminjam lain.
        $idUser = Auth::isAdmin()
            ? (int) $this->post('id_user', 0)
            : Auth::id();

        $galat = [];

        if ($idUser <= 0) {
            $galat[] = 'Peminjam wajib dipilih';
        }

        if ($tglPinjam === '' || $tglKembali === '') {
            $galat[] = 'Tanggal pinjam dan tanggal kembali wajib diisi';
        } elseif ($tglKembali < $tglPinjam) {
            $galat[] = 'Tanggal kembali tidak boleh sebelum tanggal pinjam';
        } elseif ($tglPinjam < date('Y-m-d') && !Auth::isAdmin()) {
            $galat[] = 'Tanggal pinjam tidak boleh di masa lalu';
        } elseif (!Auth::isAdmin()) {
            // Batas lama pinjam ditegakkan di sisi server, bukan hanya lewat
            // nilai bawaan form yang dapat diubah dari peramban.
            $lama = (strtotime($tglKembali) - strtotime($tglPinjam)) / 86400;
            if ($lama > MAKS_HARI_PINJAM) {
                $galat[] = 'Lama peminjaman maksimal ' . MAKS_HARI_PINJAM . ' hari';
            }
        }

        if ($keperluan === '') {
            $galat[] = 'Keperluan wajib diisi';
        }

        // Rangkum baris item; jumlah untuk alat yang sama digabungkan.
        $idAlat  = (array) ($_POST['id_alat'] ?? []);
        $jumlah  = (array) ($_POST['jumlah'] ?? []);
        $items   = [];

        foreach ($idAlat as $i => $nilai) {
            $aid = (int) $nilai;
            $qty = (int) ($jumlah[$i] ?? 0);

            if ($aid <= 0 || $qty <= 0) {
                continue;
            }

            $items[$aid] = ['id_alat' => $aid, 'jumlah' => ($items[$aid]['jumlah'] ?? 0) + $qty];
        }

        if ($items === []) {
            $galat[] = 'Pilih minimal satu alat dengan jumlah lebih dari nol';
        }

        if ($galat !== []) {
            Flash::gagal(implode('. ', $galat) . '.');
            $this->redirect($kembali);
        }

        $hasil = $this->peminjamanModel->ajukanBanyak(
            $idUser, array_values($items), $tglPinjam, $tglKembali, $keperluan
        );

        if ($hasil['id'] === 0) {
            Flash::gagal($hasil['pesan']);
            $this->redirect($kembali);
        }

        $this->logModel->catat('peminjaman', 'tambah',
            $hasil['pesan'] . ' (' . count($items) . ' jenis alat)');

        Flash::sukses($hasil['pesan']);
        $this->redirect('index.php?page=peminjaman&aksi=detail&id=' . $hasil['id']);
    }

    /**
     * Menyetujui atau menolak pengajuan (fitur petugas).
     *
     * Input  : id peminjaman, keputusan, catatan.
     * Proses : STORED PROCEDURE sp_setujui_peminjaman. Bila ditolak,
     *          TRIGGER mengembalikan stok alat secara otomatis.
     * Output : redirect ke daftar peminjaman dengan pesan hasil.
     *
     * @return void
     */
    public function setujui(): void
    {
        $this->wajibRole(ROLE_PETUGAS, ROLE_ADMIN);

        if (!$this->isPost()) {
            $this->redirect('index.php?page=peminjaman');
        }

        $this->wajibCsrf('index.php?page=peminjaman');

        $id      = (int) $this->post('id');
        $setuju  = $this->post('keputusan') === 'setuju';
        $catatan = (string) $this->post('catatan');

        if ($id <= 0) {
            Flash::gagal('Data peminjaman tidak valid.');
            $this->redirect('index.php?page=peminjaman');
        }

        $pesan = $this->peminjamanModel->setujui($id, Auth::id(), $setuju, $catatan);

        // Procedure sudah mencatat log; di sini cukup tampilkan hasilnya.
        if (stripos($pesan, 'dibatalkan') !== false || stripos($pesan, 'tidak') !== false) {
            Flash::gagal($pesan);
        } else {
            Flash::sukses($pesan);
        }

        $this->redirect('index.php?page=peminjaman&aksi=detail&id=' . $id);
    }

    /**
     * Membatalkan pengajuan sendiri selagi berstatus diajukan.
     *
     * @return void
     */
    public function batal(): void
    {
        $this->wajibRole(ROLE_PEMINJAM);

        if (!$this->isPost()) {
            $this->redirect('index.php?page=peminjaman');
        }

        $this->wajibCsrf('index.php?page=peminjaman');

        $id         = (int) $this->post('id');
        $peminjaman = $this->peminjamanModel->find($id);

        if ($peminjaman === null || (int) $peminjaman['id_user'] !== Auth::id()) {
            Flash::gagal('Data peminjaman tidak ditemukan.');
            $this->redirect('index.php?page=peminjaman');
        }

        if ($peminjaman['status'] !== 'diajukan') {
            Flash::gagal('Hanya pengajuan yang belum diproses dapat dibatalkan.');
            $this->redirect('index.php?page=peminjaman');
        }

        // Ditandai ditolak agar TRIGGER mengembalikan stok.
        $this->peminjamanModel->update($id, [
            'status'  => 'ditolak',
            'catatan' => 'Dibatalkan oleh peminjam',
        ]);

        $this->logModel->catat('peminjaman', 'batal',
            "Membatalkan pengajuan {$peminjaman['kode_peminjaman']}");

        Flash::info('Pengajuan berhasil dibatalkan.');
        $this->redirect('index.php?page=peminjaman');
    }

    /**
     * Menghapus data peminjaman (khusus admin).
     *
     * @return void
     */
    public function hapus(): void
    {
        $this->wajibRole(ROLE_ADMIN);

        if (!$this->isPost()) {
            $this->redirect('index.php?page=peminjaman');
        }

        $this->wajibCsrf('index.php?page=peminjaman');

        $id         = (int) $this->post('id');
        $peminjaman = $this->peminjamanModel->find($id);

        if ($peminjaman === null) {
            Flash::gagal('Data peminjaman tidak ditemukan.');
            $this->redirect('index.php?page=peminjaman');
        }

        if ($this->peminjamanModel->hapus($id)) {
            $this->logModel->catat('peminjaman', 'hapus',
                "Menghapus peminjaman {$peminjaman['kode_peminjaman']}");
            Flash::sukses('Data peminjaman berhasil dihapus.');
        } else {
            Flash::gagal('Data peminjaman gagal dihapus (transaksi di-rollback).');
        }

        $this->redirect('index.php?page=peminjaman');
    }

    /**
     * Daftar pengajuan yang menunggu persetujuan (halaman kerja petugas).
     *
     * @return void
     */
    public function persetujuan(): void
    {
        $this->wajibRole(ROLE_PETUGAS, ROLE_ADMIN);

        $this->view('peminjaman/persetujuan', [
            'judul'  => 'Persetujuan Peminjaman',
            'daftar' => $this->peminjamanModel->menungguPersetujuan(100),
        ]);
    }
}
