<?php
/**
 * Kelas LaporanController
 *
 * Menyusun dan mencetak laporan peminjaman serta rekap denda.
 * Fitur "Mencetak Laporan" milik petugas; admin turut diberi akses.
 *
 * @package PeminjamanAlat\Controllers
 */
class LaporanController extends Controller
{
    private PeminjamanModel   $peminjamanModel;
    private PengembalianModel $pengembalianModel;
    private AlatModel         $alatModel;
    private LogModel          $logModel;

    public function __construct()
    {
        $this->wajibRole(ROLE_PETUGAS, ROLE_ADMIN);

        $this->peminjamanModel   = new PeminjamanModel();
        $this->pengembalianModel = new PengembalianModel();
        $this->alatModel         = new AlatModel();
        $this->logModel          = new LogModel();
    }

    /**
     * Halaman laporan dengan filter rentang tanggal dan status.
     *
     * @return void
     */
    public function index(): void
    {
        [$dari, $sampai, $status] = $this->ambilFilter();

        $this->view('laporan/index', [
            'judul'      => 'Laporan Peminjaman',
            'daftar'     => $this->dataLaporan($dari, $sampai, $status),
            'rekapDenda' => $this->pengembalianModel->rekapDenda($dari, $sampai),
            'terpopuler' => $this->alatModel->terpopuler(5),
            'dari'       => $dari,
            'sampai'     => $sampai,
            'status'     => $status,
        ]);
    }

    /**
     * Versi siap cetak (tanpa layout, memicu dialog print).
     *
     * @return void
     */
    public function cetak(): void
    {
        [$dari, $sampai, $status] = $this->ambilFilter();

        $daftar = $this->dataLaporan($dari, $sampai, $status);

        $this->logModel->catat('laporan', 'cetak',
            "Mencetak laporan peminjaman {$dari} s/d {$sampai}"
            . ($status !== '' ? " (status: {$status})" : '')
            . ', ' . count($daftar) . ' baris'
        );

        $this->viewPolos('laporan/cetak', [
            'judul'      => 'Cetak Laporan',
            'daftar'     => $daftar,
            'rekapDenda' => $this->pengembalianModel->rekapDenda($dari, $sampai),
            'dari'       => $dari,
            'sampai'     => $sampai,
            'status'     => $status,
        ]);
    }

    /**
     * Mengunduh laporan sebagai berkas CSV.
     *
     * @return void
     */
    public function csv(): void
    {
        [$dari, $sampai, $status] = $this->ambilFilter();

        $daftar = $this->dataLaporan($dari, $sampai, $status);

        $this->logModel->catat('laporan', 'ekspor',
            "Mengekspor CSV laporan {$dari} s/d {$sampai}");

        $namaFile = 'laporan-peminjaman-' . $dari . '-sd-' . $sampai . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $namaFile . '"');

        $keluaran = fopen('php://output', 'w');

        // BOM agar Excel membaca UTF-8 dengan benar.
        fwrite($keluaran, "\xEF\xBB\xBF");

        fputcsv($keluaran, [
            'Kode', 'Peminjam', 'Tgl Pinjam', 'Jatuh Tempo', 'Tgl Kembali',
            'Jumlah Alat', 'Status', 'Petugas', 'Terlambat (hari)', 'Denda',
        ]);

        foreach ($daftar as $baris) {
            fputcsv($keluaran, [
                $baris['kode_peminjaman'],
                $baris['nama_peminjam'],
                $baris['tgl_pinjam'],
                $baris['tgl_harus_kembali'],
                $baris['tgl_kembali'] ?? '-',
                $baris['total_alat'],
                $baris['status'],
                $baris['nama_petugas'] ?? '-',
                $baris['terlambat_hari'] ?? 0,
                $baris['denda'] ?? 0,
            ]);
        }

        fclose($keluaran);
        exit;
    }

    /**
     * Membaca filter tanggal dan status dari query string.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function ambilFilter(): array
    {
        $dari   = (string) $this->get('dari',   date('Y-m-01'));
        $sampai = (string) $this->get('sampai', date('Y-m-t'));
        $status = (string) $this->get('status');

        // Jaga agar rentang tanggal selalu masuk akal.
        if ($dari === '' || $sampai === '') {
            $dari   = date('Y-m-01');
            $sampai = date('Y-m-t');
        }

        if ($sampai < $dari) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        if (!in_array($status, ['', 'diajukan', 'disetujui', 'ditolak', 'selesai'], true)) {
            $status = '';
        }

        return [$dari, $sampai, $status];
    }

    /**
     * Mengambil data laporan lewat STORED PROCEDURE sp_laporan_peminjaman.
     *
     * @param  string $dari
     * @param  string $sampai
     * @param  string $status
     * @return array<int, array<string, mixed>>
     */
    private function dataLaporan(string $dari, string $sampai, string $status): array
    {
        return Database::getInstance()->callProcedure(
            'sp_laporan_peminjaman', [$dari, $sampai, $status]
        );
    }
}
