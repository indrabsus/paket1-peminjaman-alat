<?php
/**
 * Kelas Auth
 *
 * Mengelola sesi login, identitas pengguna aktif, dan pemeriksaan hak
 * akses (privilege) untuk tiga level: admin, petugas, peminjam.
 *
 * @package PeminjamanAlat\Core
 */
class Auth
{
    /**
     * Memulai sesi bila belum aktif.
     */
    public static function mulai(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Menyimpan identitas pengguna ke dalam sesi.
     *
     * @param  array<string, mixed> $user Baris tabel user.
     * @return void
     */
    public static function login(array $user): void
    {
        self::mulai();

        // Cegah session fixation: ganti ID sesi setelah login sukses.
        session_regenerate_id(true);

        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['login_at'] = time();
    }

    /**
     * Menghapus seluruh data sesi.
     */
    public static function logout(): void
    {
        self::mulai();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }

        session_destroy();
    }

    /**
     * Apakah ada pengguna yang sedang login?
     *
     * @return bool
     */
    public static function check(): bool
    {
        self::mulai();
        return isset($_SESSION['user_id']);
    }

    /**
     * ID pengguna aktif.
     *
     * @return int 0 bila belum login.
     */
    public static function id(): int
    {
        self::mulai();
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    /**
     * Nama lengkap pengguna aktif.
     *
     * @return string
     */
    public static function nama(): string
    {
        self::mulai();
        return (string) ($_SESSION['nama'] ?? '');
    }

    /**
     * Username pengguna aktif.
     *
     * @return string
     */
    public static function username(): string
    {
        self::mulai();
        return (string) ($_SESSION['username'] ?? '');
    }

    /**
     * Role pengguna aktif.
     *
     * @return string
     */
    public static function role(): string
    {
        self::mulai();
        return (string) ($_SESSION['role'] ?? '');
    }

    /**
     * Memeriksa apakah pengguna memiliki salah satu role yang diminta.
     *
     * @param  string ...$roles
     * @return bool
     */
    public static function hasRole(string ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    /** @return bool */
    public static function isAdmin(): bool
    {
        return self::role() === ROLE_ADMIN;
    }

    /** @return bool */
    public static function isPetugas(): bool
    {
        return self::role() === ROLE_PETUGAS;
    }

    /** @return bool */
    public static function isPeminjam(): bool
    {
        return self::role() === ROLE_PEMINJAM;
    }

    // -----------------------------------------------------------------
    // Perlindungan terhadap CSRF
    // -----------------------------------------------------------------

    /**
     * Mengambil (atau membuat) token CSRF untuk sesi ini.
     *
     * @return string
     */
    public static function csrfToken(): string
    {
        self::mulai();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Memvalidasi token CSRF yang dikirim form.
     *
     * @param  string|null $token
     * @return bool
     */
    public static function cekCsrf(?string $token): bool
    {
        self::mulai();
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
