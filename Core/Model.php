<?php
/**
 * Kelas Model (abstrak)
 *
 * Induk seluruh model. Menyediakan operasi CRUD dasar sehingga model
 * turunan cukup mendefinisikan nama tabel dan kolom yang boleh diisi.
 *
 * @package PeminjamanAlat\Core
 */
abstract class Model
{
    /** @var Database */
    protected Database $db;

    /** @var string Nama tabel */
    protected string $table = '';

    /** @var string Nama primary key */
    protected string $primaryKey = 'id';

    /** @var array<int, string> Kolom yang boleh diisi lewat create/update */
    protected array $fillable = [];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mengambil seluruh baris tabel.
     *
     * @param  string $orderBy Klausa ORDER BY tanpa kata kunci.
     * @param  int    $limit   Batas baris (0 = tanpa batas).
     * @return array<int, array<string, mixed>>
     */
    public function all(string $orderBy = '', int $limit = 0): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        if ($orderBy !== '') {
            $sql .= ' ORDER BY ' . $orderBy;
        }
        if ($limit > 0) {
            $sql .= ' LIMIT ' . $limit;
        }
        return $this->db->fetchAll($sql);
    }

    /**
     * Mencari satu baris berdasarkan primary key.
     *
     * @param  int $id
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1",
            [$id]
        );
    }

    /**
     * Mencari satu baris berdasarkan kolom tertentu.
     *
     * @param  string $kolom
     * @param  mixed  $nilai
     * @return array<string, mixed>|null
     */
    public function findBy(string $kolom, $nilai): ?array
    {
        $kolom = $this->kolomAman($kolom);
        return $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$kolom}` = ? LIMIT 1",
            [$nilai]
        );
    }

    /**
     * Menyimpan baris baru.
     *
     * @param  array<string, mixed> $data
     * @return int ID baris baru.
     */
    public function create(array $data): int
    {
        $data = $this->saring($data);
        if ($data === []) {
            return 0;
        }

        $kolom       = array_keys($data);
        $placeholder = implode(', ', array_fill(0, count($kolom), '?'));
        $daftarKolom = '`' . implode('`, `', $kolom) . '`';

        $this->db->execute(
            "INSERT INTO `{$this->table}` ({$daftarKolom}) VALUES ({$placeholder})",
            array_values($data)
        );

        return $this->db->lastInsertId();
    }

    /**
     * Memperbarui baris berdasarkan primary key.
     *
     * @param  int                  $id
     * @param  array<string, mixed> $data
     * @return int Jumlah baris terpengaruh.
     */
    public function update(int $id, array $data): int
    {
        $data = $this->saring($data);
        if ($data === []) {
            return 0;
        }

        $set = [];
        foreach (array_keys($data) as $kolom) {
            $set[] = "`{$kolom}` = ?";
        }

        $params   = array_values($data);
        $params[] = $id;

        return $this->db->execute(
            "UPDATE `{$this->table}` SET " . implode(', ', $set)
            . " WHERE `{$this->primaryKey}` = ?",
            $params
        );
    }

    /**
     * Menghapus baris berdasarkan primary key.
     *
     * @param  int $id
     * @return int Jumlah baris terpengaruh.
     */
    public function delete(int $id): int
    {
        return $this->db->execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    /**
     * Menghitung jumlah baris, opsional dengan kondisi.
     *
     * @param  string $where  Klausa WHERE tanpa kata kunci.
     * @param  array  $params
     * @return int
     */
    public function count(string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) FROM `{$this->table}`";
        if ($where !== '') {
            $sql .= ' WHERE ' . $where;
        }
        return (int) $this->db->fetchColumn($sql, $params);
    }

    /**
     * Memeriksa apakah sebuah nilai sudah dipakai (untuk validasi unik).
     *
     * @param  string   $kolom
     * @param  mixed    $nilai
     * @param  int|null $kecualiId ID yang dikecualikan saat proses ubah.
     * @return bool
     */
    public function exists(string $kolom, $nilai, ?int $kecualiId = null): bool
    {
        $kolom  = $this->kolomAman($kolom);
        $sql    = "SELECT COUNT(*) FROM `{$this->table}` WHERE `{$kolom}` = ?";
        $params = [$nilai];

        if ($kecualiId !== null) {
            $sql     .= " AND `{$this->primaryKey}` <> ?";
            $params[] = $kecualiId;
        }

        return ((int) $this->db->fetchColumn($sql, $params)) > 0;
    }

    /**
     * Membuang key yang tidak terdaftar pada $fillable.
     *
     * @param  array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function saring(array $data): array
    {
        if ($this->fillable === []) {
            return $data;
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }

    /**
     * Memvalidasi nama kolom agar hanya berisi karakter aman.
     * Mencegah injeksi lewat nama kolom yang berasal dari luar.
     *
     * @param  string $kolom
     * @return string
     * @throws InvalidArgumentException
     */
    protected function kolomAman(string $kolom): string
    {
        if (preg_match('/^[A-Za-z0-9_]+$/', $kolom) !== 1) {
            throw new InvalidArgumentException("Nama kolom tidak valid: {$kolom}");
        }
        return $kolom;
    }
}
