<?php
/**
 * Kumpulan fungsi pembantu yang dipakai lintas view dan controller.
 *
 * @package PeminjamanAlat\Core
 */

/**
 * Escape HTML. Wajib dipakai saat mencetak data dari basis data.
 *
 * @param  mixed $nilai
 * @return string
 */
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

/**
 * Memformat angka menjadi Rupiah.
 *
 * @param  float|int|string $angka
 * @return string mis. "Rp 15.000"
 */
function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/**
 * Memformat tanggal ke format Indonesia.
 *
 * @param  string|null $tanggal   Format Y-m-d atau Y-m-d H:i:s.
 * @param  bool        $denganJam
 * @return string
 */
function tanggalIndo(?string $tanggal, bool $denganJam = false): string
{
    if (empty($tanggal) || $tanggal === '0000-00-00') {
        return '-';
    }

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    $ts   = strtotime($tanggal);
    $hasil = date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);

    return $denganJam ? $hasil . ', ' . date('H:i', $ts) : $hasil;
}

/**
 * Badge Bootstrap untuk status peminjaman.
 *
 * @param  string $status
 * @return string HTML badge.
 */
function badgeStatus(string $status): string
{
    $peta = [
        'diajukan'  => ['warning text-dark', 'Diajukan',  'fa-hourglass-half'],
        'disetujui' => ['primary',           'Disetujui', 'fa-circle-check'],
        'ditolak'   => ['danger',            'Ditolak',   'fa-circle-xmark'],
        'selesai'   => ['success',           'Selesai',   'fa-flag-checkered'],
    ];

    [$warna, $label, $ikon] = $peta[$status] ?? ['secondary', ucfirst($status), 'fa-circle'];

    return '<span class="badge text-bg-' . $warna . '">'
         . '<i class="fa-solid ' . $ikon . ' me-1"></i>' . e($label) . '</span>';
}

/**
 * Badge Bootstrap untuk kondisi alat.
 *
 * @param  string $kondisi
 * @return string HTML badge.
 */
function badgeKondisi(string $kondisi): string
{
    $peta = [
        'baik'         => ['success', 'Baik'],
        'rusak_ringan' => ['warning text-dark', 'Rusak Ringan'],
        'rusak_berat'  => ['danger',  'Rusak Berat'],
        'hilang'       => ['dark',    'Hilang'],
    ];

    [$warna, $label] = $peta[$kondisi] ?? ['secondary', ucfirst($kondisi)];

    return '<span class="badge text-bg-' . $warna . '">' . e($label) . '</span>';
}

/**
 * Badge Bootstrap untuk role pengguna.
 *
 * @param  string $role
 * @return string HTML badge.
 */
function badgeRole(string $role): string
{
    $peta = [
        ROLE_ADMIN    => ['danger',  'Admin',    'fa-user-shield'],
        ROLE_PETUGAS  => ['primary', 'Petugas',  'fa-user-gear'],
        ROLE_PEMINJAM => ['success', 'Peminjam', 'fa-user'],
    ];

    [$warna, $label, $ikon] = $peta[$role] ?? ['secondary', ucfirst($role), 'fa-user'];

    return '<span class="badge text-bg-' . $warna . '">'
         . '<i class="fa-solid ' . $ikon . ' me-1"></i>' . e($label) . '</span>';
}

/**
 * Menghitung sisa hari menuju jatuh tempo.
 *
 * @param  string $tglHarusKembali
 * @return int Negatif berarti sudah lewat.
 */
function sisaHari(string $tglHarusKembali): int
{
    $jatuhTempo = new DateTime($tglHarusKembali);
    $hariIni    = new DateTime(date('Y-m-d'));
    return (int) $hariIni->diff($jatuhTempo)->format('%r%a');
}

/**
 * Memotong teks panjang dengan tetap menghormati karakter multibyte.
 *
 * Ekstensi mbstring tidak selalu aktif pada instalasi PHP bawaan, sehingga
 * disediakan jalur cadangan memakai regex bermodifier /u yang juga
 * UTF-8 aware.
 *
 * @param  string|null $teks
 * @param  int         $panjang Jumlah karakter maksimal.
 * @return string
 */
function potong(?string $teks, int $panjang = 50): string
{
    $teks = trim((string) $teks);
    if ($teks === '') {
        return '-';
    }

    if (function_exists('mb_strlen')) {
        return mb_strlen($teks) > $panjang
            ? mb_substr($teks, 0, $panjang) . '…'
            : $teks;
    }

    if (preg_match_all('/./us', $teks) <= $panjang) {
        return $teks;
    }

    preg_match('/^.{0,' . $panjang . '}/us', $teks, $cocok);
    return ($cocok[0] ?? substr($teks, 0, $panjang)) . '…';
}

/**
 * Membuat input hidden berisi token CSRF.
 *
 * @return string
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(Auth::csrfToken()) . '">';
}

/**
 * Menandai menu aktif pada sidebar.
 *
 * @param  string $halaman Nilai parameter ?page= yang dibandingkan.
 * @return string ' active' bila cocok.
 */
function menuAktif(string $halaman): string
{
    $sekarang = $_GET['page'] ?? '';
    return $sekarang === $halaman ? ' active' : '';
}
