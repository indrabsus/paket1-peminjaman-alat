<?php
/**
 * Kelas Controller (abstrak)
 *
 * Induk seluruh controller. Menyediakan pemuatan view, redirect,
 * pengambilan input yang sudah dibersihkan, serta penjagaan hak akses.
 *
 * @package PeminjamanAlat\Core
 */
abstract class Controller
{
    /**
     * Merender sebuah view di dalam layout (header + menu + footer).
     *
     * @param  string               $view Path relatif terhadap folder page/.
     * @param  array<string, mixed> $data Variabel yang diekstrak ke view.
     * @return void
     */
    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $berkas = BASE_PATH . '/page/' . $view . '.php';
        if (!is_file($berkas)) {
            $this->error404("Halaman '{$view}' tidak ditemukan");
            return;
        }

        require BASE_PATH . '/components/header.php';
        require BASE_PATH . '/components/menu.php';
        require $berkas;
        require BASE_PATH . '/components/footer.php';
    }

    /**
     * Merender view tanpa layout (mis. halaman login atau cetak).
     *
     * @param  string               $view
     * @param  array<string, mixed> $data
     * @return void
     */
    protected function viewPolos(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $berkas = BASE_PATH . '/page/' . $view . '.php';
        if (!is_file($berkas)) {
            $this->error404("Halaman '{$view}' tidak ditemukan");
            return;
        }

        require $berkas;
    }

    /**
     * Berpindah halaman lalu menghentikan eksekusi.
     *
     * @param  string $url
     * @return never
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Mengambil nilai dari $_POST dengan trim.
     *
     * @param  string $kunci
     * @param  mixed  $bawaan
     * @return mixed
     */
    protected function post(string $kunci, $bawaan = '')
    {
        if (!isset($_POST[$kunci])) {
            return $bawaan;
        }
        return is_string($_POST[$kunci]) ? trim($_POST[$kunci]) : $_POST[$kunci];
    }

    /**
     * Mengambil nilai dari $_GET dengan trim.
     *
     * @param  string $kunci
     * @param  mixed  $bawaan
     * @return mixed
     */
    protected function get(string $kunci, $bawaan = '')
    {
        if (!isset($_GET[$kunci])) {
            return $bawaan;
        }
        return is_string($_GET[$kunci]) ? trim($_GET[$kunci]) : $_GET[$kunci];
    }

    /**
     * Apakah request saat ini berupa POST?
     *
     * @return bool
     */
    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    // -----------------------------------------------------------------
    // Penjagaan hak akses
    // -----------------------------------------------------------------

    /**
     * Menolak akses bila pengguna belum login.
     *
     * @return void
     */
    protected function wajibLogin(): void
    {
        if (!Auth::check()) {
            Flash::peringatan('Silakan login terlebih dahulu.');
            $this->redirect('index.php?page=login');
        }
    }

    /**
     * Menolak akses bila role pengguna tidak termasuk daftar yang diizinkan.
     *
     * @param  string ...$roles
     * @return void
     */
    protected function wajibRole(string ...$roles): void
    {
        $this->wajibLogin();

        if (!Auth::hasRole(...$roles)) {
            $this->error403();
        }
    }

    /**
     * Memvalidasi token CSRF pada request POST.
     *
     * @param  string $kembaliKe URL tujuan bila token tidak valid.
     * @return void
     */
    protected function wajibCsrf(string $kembaliKe): void
    {
        if (!Auth::cekCsrf($_POST['csrf_token'] ?? null)) {
            Flash::gagal('Token keamanan tidak valid. Silakan ulangi.');
            $this->redirect($kembaliKe);
        }
    }

    // -----------------------------------------------------------------
    // Halaman error
    // -----------------------------------------------------------------

    /**
     * Menampilkan halaman 403 lalu berhenti.
     *
     * @return never
     */
    protected function error403(): void
    {
        http_response_code(403);
        $judul  = '403 - Akses Ditolak';
        $pesan  = 'Anda tidak memiliki hak akses untuk membuka halaman ini.';
        require BASE_PATH . '/components/header.php';
        require BASE_PATH . '/components/menu.php';
        require BASE_PATH . '/page/error.php';
        require BASE_PATH . '/components/footer.php';
        exit;
    }

    /**
     * Menampilkan halaman 404 lalu berhenti.
     *
     * @param  string $pesan
     * @return never
     */
    protected function error404(string $pesan = 'Halaman yang Anda cari tidak ditemukan.'): void
    {
        http_response_code(404);
        $judul = '404 - Tidak Ditemukan';
        require BASE_PATH . '/components/header.php';
        require BASE_PATH . '/components/menu.php';
        require BASE_PATH . '/page/error.php';
        require BASE_PATH . '/components/footer.php';
        exit;
    }
}
