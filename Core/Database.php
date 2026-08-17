<?php
/**
 * Kelas Database
 *
 * Pembungkus MySQLi berpola Singleton. Seluruh query dijalankan dengan
 * prepared statement sehingga aplikasi aman dari SQL Injection.
 * Menyediakan pula dukungan transaksi (COMMIT / ROLLBACK) dan pemanggilan
 * stored procedure.
 *
 * @package PeminjamanAlat\Core
 */
class Database
{
    /** @var Database|null Instance tunggal */
    private static ?Database $instance = null;

    /** @var mysqli Koneksi aktif */
    private mysqli $conn;

    /** @var bool Penanda transaksi sedang berjalan */
    private bool $inTransaction = false;

    /**
     * Konstruktor privat: membuka koneksi ke MySQL.
     */
    private function __construct()
    {
        // Ubah error MySQLi menjadi exception agar mudah ditangani.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
            $this->conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            $this->gagalKoneksi($e->getMessage());
        }
    }

    /** Mencegah objek digandakan. */
    private function __clone() {}

    /**
     * Mengambil instance koneksi.
     *
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Mengembalikan objek mysqli mentah (untuk kebutuhan khusus).
     *
     * @return mysqli
     */
    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    // -----------------------------------------------------------------
    // Eksekusi query
    // -----------------------------------------------------------------

    /**
     * Menyiapkan dan menjalankan sebuah prepared statement.
     *
     * @param  string $sql    Query dengan placeholder tanda tanya.
     * @param  array  $params Nilai parameter secara berurutan.
     * @return mysqli_stmt
     */
    private function jalankan(string $sql, array $params = []): mysqli_stmt
    {
        $stmt = $this->conn->prepare($sql);

        if ($params !== []) {
            $stmt->bind_param($this->tipeParam($params), ...$params);
        }

        $stmt->execute();
        return $stmt;
    }

    /**
     * Menyusun string tipe untuk bind_param berdasarkan tipe data PHP.
     *
     * @param  array $params
     * @return string mis. "isds"
     */
    private function tipeParam(array $params): string
    {
        $tipe = '';
        foreach ($params as $nilai) {
            if (is_int($nilai)) {
                $tipe .= 'i';
            } elseif (is_float($nilai)) {
                $tipe .= 'd';
            } else {
                $tipe .= 's';
            }
        }
        return $tipe;
    }

    /**
     * Mengambil seluruh baris hasil query.
     *
     * @param  string $sql
     * @param  array  $params
     * @return array<int, array<string, mixed>>
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt   = $this->jalankan($sql, $params);
        $result = $stmt->get_result();
        $baris  = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $baris;
    }

    /**
     * Mengambil satu baris hasil query.
     *
     * @param  string $sql
     * @param  array  $params
     * @return array<string, mixed>|null
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt   = $this->jalankan($sql, $params);
        $result = $stmt->get_result();
        $baris  = $result ? $result->fetch_assoc() : null;
        $stmt->close();
        return $baris ?: null;
    }

    /**
     * Mengambil satu nilai kolom (scalar).
     *
     * @param  string $sql
     * @param  array  $params
     * @return mixed
     */
    public function fetchColumn(string $sql, array $params = [])
    {
        $baris = $this->fetchOne($sql, $params);
        return $baris === null ? null : reset($baris);
    }

    /**
     * Menjalankan INSERT/UPDATE/DELETE.
     *
     * @param  string $sql
     * @param  array  $params
     * @return int Jumlah baris terpengaruh.
     */
    public function execute(string $sql, array $params = []): int
    {
        $stmt      = $this->jalankan($sql, $params);
        $terdampak = $stmt->affected_rows;
        $stmt->close();
        return $terdampak;
    }

    /**
     * ID auto increment terakhir.
     *
     * @return int
     */
    public function lastInsertId(): int
    {
        return (int) $this->conn->insert_id;
    }

    // -----------------------------------------------------------------
    // Stored procedure
    // -----------------------------------------------------------------

    /**
     * Memanggil stored procedure yang mengembalikan result set.
     *
     * @param  string $nama   Nama procedure.
     * @param  array  $params Parameter IN.
     * @return array<int, array<string, mixed>>
     */
    public function callProcedure(string $nama, array $params = []): array
    {
        $placeholder = implode(',', array_fill(0, count($params), '?'));
        $sql         = "CALL `{$nama}`({$placeholder})";

        $stmt   = $this->jalankan($sql, $params);
        $result = $stmt->get_result();
        $baris  = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        // Bersihkan result set sisa agar koneksi siap dipakai lagi.
        while ($this->conn->more_results() && $this->conn->next_result()) {
            if ($sisa = $this->conn->store_result()) {
                $sisa->free();
            }
        }

        return $baris;
    }

    /**
     * Memanggil stored procedure yang memiliki parameter OUT.
     *
     * @param  string $nama    Nama procedure.
     * @param  array  $paramIn Parameter IN berurutan.
     * @param  array  $namaOut Nama variabel OUT, mis. ['@id', '@pesan'].
     * @return array<string, mixed> Nilai variabel OUT.
     */
    public function callProcedureOut(string $nama, array $paramIn, array $namaOut): array
    {
        $placeholder = array_fill(0, count($paramIn), '?');
        $semua       = array_merge($placeholder, $namaOut);
        $sql         = "CALL `{$nama}`(" . implode(',', $semua) . ")";

        $stmt = $this->jalankan($sql, $paramIn);
        $stmt->close();

        // Habiskan result set sisa sebelum SELECT variabel OUT.
        while ($this->conn->more_results() && $this->conn->next_result()) {
            if ($sisa = $this->conn->store_result()) {
                $sisa->free();
            }
        }

        $pilih = [];
        foreach ($namaOut as $var) {
            $pilih[] = $var . ' AS `' . ltrim($var, '@') . '`';
        }

        return $this->fetchOne('SELECT ' . implode(', ', $pilih)) ?? [];
    }

    // -----------------------------------------------------------------
    // Transaksi
    // -----------------------------------------------------------------

    /** Memulai transaksi. */
    public function beginTransaction(): void
    {
        if (!$this->inTransaction) {
            $this->conn->begin_transaction();
            $this->inTransaction = true;
        }
    }

    /** Menyimpan permanen seluruh perubahan transaksi. */
    public function commit(): void
    {
        if ($this->inTransaction) {
            $this->conn->commit();
            $this->inTransaction = false;
        }
    }

    /** Membatalkan seluruh perubahan transaksi. */
    public function rollback(): void
    {
        if ($this->inTransaction) {
            $this->conn->rollback();
            $this->inTransaction = false;
        }
    }

    /**
     * Menampilkan halaman kegagalan koneksi lalu menghentikan aplikasi.
     *
     * @param  string $pesan
     * @return never
     */
    private function gagalKoneksi(string $pesan): void
    {
        $detail = APP_DEBUG
            ? '<p class="text-muted small">' . htmlspecialchars($pesan) . '</p>'
            : '';

        http_response_code(500);
        exit(
            '<!doctype html><html lang="id"><head><meta charset="utf-8">'
            . '<title>Koneksi Gagal</title>'
            . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
            . '</head><body class="bg-light"><div class="container py-5">'
            . '<div class="alert alert-danger shadow-sm">'
            . '<h4 class="alert-heading">Koneksi basis data gagal</h4>'
            . '<p>Pastikan layanan MySQL berjalan dan basis data <code>' . DB_NAME . '</code> '
            . 'sudah diimpor dari <code>database/peminjaman_alat.sql</code>.</p>'
            . $detail
            . '</div></div></body></html>'
        );
    }
}
