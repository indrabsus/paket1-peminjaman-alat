<?php
/**
 * Kelas Flash
 *
 * Pesan sekali tampil (flash message) yang disimpan di sesi lalu dihapus
 * begitu selesai dirender.
 *
 * @package PeminjamanAlat\Core
 */
class Flash
{
    /**
     * Menyimpan pesan.
     *
     * @param  string $tipe  success|danger|warning|info
     * @param  string $pesan
     * @return void
     */
    public static function set(string $tipe, string $pesan): void
    {
        Auth::mulai();
        $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
    }

    /** @param string $pesan */
    public static function sukses(string $pesan): void
    {
        self::set('success', $pesan);
    }

    /** @param string $pesan */
    public static function gagal(string $pesan): void
    {
        self::set('danger', $pesan);
    }

    /** @param string $pesan */
    public static function info(string $pesan): void
    {
        self::set('info', $pesan);
    }

    /** @param string $pesan */
    public static function peringatan(string $pesan): void
    {
        self::set('warning', $pesan);
    }

    /**
     * Mengambil sekaligus menghapus pesan.
     *
     * @return array{tipe: string, pesan: string}|null
     */
    public static function ambil(): ?array
    {
        Auth::mulai();
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    /**
     * Merender pesan sebagai alert Bootstrap.
     *
     * @return string HTML siap cetak.
     */
    public static function render(): string
    {
        $flash = self::ambil();
        if ($flash === null) {
            return '';
        }

        $ikon = [
            'success' => 'fa-circle-check',
            'danger'  => 'fa-circle-xmark',
            'warning' => 'fa-triangle-exclamation',
            'info'    => 'fa-circle-info',
        ][$flash['tipe']] ?? 'fa-circle-info';

        return '<div class="alert alert-' . htmlspecialchars($flash['tipe'])
             . ' alert-dismissible fade show shadow-sm" role="alert">'
             . '<i class="fa-solid ' . $ikon . ' me-2"></i>'
             . htmlspecialchars($flash['pesan'])
             . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>'
             . '</div>';
    }
}
