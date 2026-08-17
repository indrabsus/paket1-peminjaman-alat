-- =====================================================================
-- UJI KOMPETENSI KEAHLIAN RPL 2025/2026 - PAKET 1
-- Aplikasi Peminjaman Alat
-- File     : peminjaman_alat.sql
-- Database : MySQL / MariaDB
-- =====================================================================

DROP DATABASE IF EXISTS `peminjaman_alat`;
CREATE DATABASE `peminjaman_alat` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `peminjaman_alat`;

-- =====================================================================
-- 1. STRUKTUR TABEL
-- =====================================================================

-- ---------------------------------------------------------------------
-- Tabel : user
-- Menyimpan seluruh pengguna aplikasi dengan 3 level hak akses.
-- ---------------------------------------------------------------------
CREATE TABLE `user` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `username`    VARCHAR(50)  NOT NULL,
  `password`    VARCHAR(255) NOT NULL COMMENT 'hash bcrypt',
  `nama`        VARCHAR(100) NOT NULL,
  `email`       VARCHAR(100) DEFAULT NULL,
  `no_hp`       VARCHAR(20)  DEFAULT NULL,
  `alamat`      TEXT         DEFAULT NULL,
  `role`        ENUM('admin','petugas','peminjam') NOT NULL DEFAULT 'peminjam',
  `status`      ENUM('aktif','nonaktif')           NOT NULL DEFAULT 'aktif',
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME     DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_username` (`username`),
  KEY `idx_user_role` (`role`),
  KEY `idx_user_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- Tabel : kategori
-- Pengelompokan alat (mis. Elektronik, Perkakas, Jaringan).
-- ---------------------------------------------------------------------
CREATE TABLE `kategori` (
  `id`            INT(11)     NOT NULL AUTO_INCREMENT,
  `kode_kategori` VARCHAR(20) NOT NULL,
  `nama_kategori` VARCHAR(80) NOT NULL,
  `keterangan`    TEXT        DEFAULT NULL,
  `created_at`    DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kategori_kode` (`kode_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- Tabel : alat
-- Master data alat. `stok` = jumlah fisik, `stok_tersedia` = sisa yang
-- boleh dipinjam (dikelola otomatis oleh TRIGGER).
-- ---------------------------------------------------------------------
CREATE TABLE `alat` (
  `id`            INT(11)     NOT NULL AUTO_INCREMENT,
  `kode_alat`     VARCHAR(20) NOT NULL,
  `nama_alat`     VARCHAR(120) NOT NULL,
  `id_kategori`   INT(11)     NOT NULL,
  `merk`          VARCHAR(80) DEFAULT NULL,
  `spesifikasi`   TEXT        DEFAULT NULL,
  `kondisi`       ENUM('baik','rusak_ringan','rusak_berat') NOT NULL DEFAULT 'baik',
  `stok`          INT(11)     NOT NULL DEFAULT 0,
  `stok_tersedia` INT(11)     NOT NULL DEFAULT 0,
  `lokasi`        VARCHAR(80) DEFAULT NULL,
  `gambar`        VARCHAR(255) DEFAULT NULL,
  `created_at`    DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME    DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_alat_kode` (`kode_alat`),
  KEY `idx_alat_kategori` (`id_kategori`),
  KEY `idx_alat_nama` (`nama_alat`),
  CONSTRAINT `fk_alat_kategori` FOREIGN KEY (`id_kategori`)
      REFERENCES `kategori` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- Tabel : peminjaman  (header)
-- Alur status:
--   diajukan -> disetujui -> selesai
--   diajukan -> ditolak
-- ---------------------------------------------------------------------
CREATE TABLE `peminjaman` (
  `id`                INT(11)     NOT NULL AUTO_INCREMENT,
  `kode_peminjaman`   VARCHAR(25) NOT NULL,
  `id_user`           INT(11)     NOT NULL COMMENT 'peminjam',
  `id_petugas`        INT(11)     DEFAULT NULL COMMENT 'yang menyetujui',
  `tgl_pinjam`        DATE        NOT NULL,
  `tgl_harus_kembali` DATE        NOT NULL,
  `tgl_approve`       DATETIME    DEFAULT NULL,
  `keperluan`         TEXT        DEFAULT NULL,
  `catatan`           TEXT        DEFAULT NULL,
  `status`            ENUM('diajukan','disetujui','ditolak','selesai') NOT NULL DEFAULT 'diajukan',
  `created_at`        DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        DATETIME    DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_peminjaman_kode` (`kode_peminjaman`),
  KEY `idx_peminjaman_user` (`id_user`),
  KEY `idx_peminjaman_petugas` (`id_petugas`),
  KEY `idx_peminjaman_status` (`status`),
  KEY `idx_peminjaman_tgl` (`tgl_pinjam`),
  CONSTRAINT `fk_peminjaman_user` FOREIGN KEY (`id_user`)
      REFERENCES `user` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_peminjaman_petugas` FOREIGN KEY (`id_petugas`)
      REFERENCES `user` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- Tabel : detail_peminjaman  (detail)
-- Relasi many-to-many antara peminjaman dan alat.
-- ---------------------------------------------------------------------
CREATE TABLE `detail_peminjaman` (
  `id`            INT(11) NOT NULL AUTO_INCREMENT,
  `id_peminjaman` INT(11) NOT NULL,
  `id_alat`       INT(11) NOT NULL,
  `jumlah`        INT(11) NOT NULL DEFAULT 1,
  `jumlah_kembali` INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_detail_peminjaman` (`id_peminjaman`),
  KEY `idx_detail_alat` (`id_alat`),
  CONSTRAINT `fk_detail_peminjaman` FOREIGN KEY (`id_peminjaman`)
      REFERENCES `peminjaman` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_detail_alat` FOREIGN KEY (`id_alat`)
      REFERENCES `alat` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- Tabel : pengembalian
-- Satu peminjaman menghasilkan satu record pengembalian.
-- ---------------------------------------------------------------------
CREATE TABLE `pengembalian` (
  `id`             INT(11)       NOT NULL AUTO_INCREMENT,
  `id_peminjaman`  INT(11)       NOT NULL,
  `id_petugas`     INT(11)       DEFAULT NULL,
  `tgl_kembali`    DATE          NOT NULL,
  `terlambat_hari` INT(11)       NOT NULL DEFAULT 0,
  `denda`          DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `kondisi_alat`   ENUM('baik','rusak_ringan','rusak_berat','hilang') NOT NULL DEFAULT 'baik',
  `catatan`        TEXT          DEFAULT NULL,
  `created_at`     DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pengembalian_peminjaman` (`id_peminjaman`),
  KEY `idx_pengembalian_petugas` (`id_petugas`),
  CONSTRAINT `fk_pengembalian_peminjaman` FOREIGN KEY (`id_peminjaman`)
      REFERENCES `peminjaman` (`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_pengembalian_petugas` FOREIGN KEY (`id_petugas`)
      REFERENCES `user` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- Tabel : log_aktifitas
-- Jejak audit seluruh aksi penting (fitur Log Aktifitas untuk Admin).
-- ---------------------------------------------------------------------
CREATE TABLE `log_aktifitas` (
  `id`         INT(11)     NOT NULL AUTO_INCREMENT,
  `id_user`    INT(11)     DEFAULT NULL,
  `modul`      VARCHAR(50) NOT NULL,
  `aksi`       VARCHAR(30) NOT NULL COMMENT 'login/logout/tambah/ubah/hapus/approve/kembali',
  `keterangan` TEXT        DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `waktu`      DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_log_user` (`id_user`),
  KEY `idx_log_waktu` (`waktu`),
  KEY `idx_log_modul` (`modul`),
  CONSTRAINT `fk_log_user` FOREIGN KEY (`id_user`)
      REFERENCES `user` (`id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ---------------------------------------------------------------------
-- Tabel : pengaturan
-- Konfigurasi aplikasi (tarif denda, nama instansi, dst).
-- ---------------------------------------------------------------------
CREATE TABLE `pengaturan` (
  `kunci` VARCHAR(50)  NOT NULL,
  `nilai` VARCHAR(255) NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- =====================================================================
-- 2. VIEW (operasi relasional / JOIN yang sering dipakai)
-- =====================================================================

CREATE OR REPLACE VIEW `v_alat_lengkap` AS
SELECT  a.`id`,
        a.`kode_alat`,
        a.`nama_alat`,
        a.`merk`,
        a.`kondisi`,
        a.`stok`,
        a.`stok_tersedia`,
        a.`lokasi`,
        a.`gambar`,
        a.`id_kategori`,
        k.`nama_kategori`
FROM `alat` a
INNER JOIN `kategori` k ON k.`id` = a.`id_kategori`;

CREATE OR REPLACE VIEW `v_peminjaman_lengkap` AS
SELECT  p.`id`,
        p.`kode_peminjaman`,
        p.`tgl_pinjam`,
        p.`tgl_harus_kembali`,
        p.`status`,
        p.`keperluan`,
        p.`catatan`,
        p.`tgl_approve`,
        p.`id_user`,
        u.`nama`  AS `nama_peminjam`,
        u.`username` AS `username_peminjam`,
        p.`id_petugas`,
        g.`nama`  AS `nama_petugas`,
        (SELECT COALESCE(SUM(d.`jumlah`),0) FROM `detail_peminjaman` d
          WHERE d.`id_peminjaman` = p.`id`) AS `total_alat`,
        r.`tgl_kembali`,
        r.`terlambat_hari`,
        r.`denda`
FROM `peminjaman` p
INNER JOIN `user` u ON u.`id` = p.`id_user`
LEFT  JOIN `user` g ON g.`id` = p.`id_petugas`
LEFT  JOIN `pengembalian` r ON r.`id_peminjaman` = p.`id`;


-- =====================================================================
-- 3. FUNCTION
-- =====================================================================
DELIMITER $$

-- ---------------------------------------------------------------------
-- fn_tarif_denda() -> tarif denda per hari dari tabel pengaturan
-- ---------------------------------------------------------------------
DROP FUNCTION IF EXISTS `fn_tarif_denda`$$
CREATE FUNCTION `fn_tarif_denda`() RETURNS DECIMAL(12,2)
    READS SQL DATA
BEGIN
    DECLARE v_tarif DECIMAL(12,2) DEFAULT 0;
    SELECT CAST(`nilai` AS DECIMAL(12,2)) INTO v_tarif
      FROM `pengaturan` WHERE `kunci` = 'denda_per_hari' LIMIT 1;
    RETURN IFNULL(v_tarif, 0);
END$$

-- ---------------------------------------------------------------------
-- fn_hitung_denda(tgl_harus_kembali, tgl_kembali)
-- Input  : tanggal jatuh tempo dan tanggal pengembalian
-- Proses : selisih hari x tarif denda; negatif dianggap 0
-- Output : nominal denda
-- ---------------------------------------------------------------------
DROP FUNCTION IF EXISTS `fn_hitung_denda`$$
CREATE FUNCTION `fn_hitung_denda`(p_harus_kembali DATE, p_kembali DATE)
    RETURNS DECIMAL(12,2)
    READS SQL DATA
BEGIN
    DECLARE v_telat INT DEFAULT 0;
    SET v_telat = DATEDIFF(p_kembali, p_harus_kembali);
    IF v_telat <= 0 THEN
        RETURN 0.00;
    END IF;
    RETURN v_telat * fn_tarif_denda();
END$$

-- ---------------------------------------------------------------------
-- fn_hitung_terlambat(tgl_harus_kembali, tgl_kembali) -> jumlah hari
-- ---------------------------------------------------------------------
DROP FUNCTION IF EXISTS `fn_hitung_terlambat`$$
CREATE FUNCTION `fn_hitung_terlambat`(p_harus_kembali DATE, p_kembali DATE)
    RETURNS INT
    DETERMINISTIC
BEGIN
    DECLARE v_telat INT DEFAULT 0;
    SET v_telat = DATEDIFF(p_kembali, p_harus_kembali);
    IF v_telat < 0 THEN
        SET v_telat = 0;
    END IF;
    RETURN v_telat;
END$$

-- ---------------------------------------------------------------------
-- fn_generate_kode_peminjaman() -> PJM-YYYYMMDD-0001
-- ---------------------------------------------------------------------
DROP FUNCTION IF EXISTS `fn_generate_kode_peminjaman`$$
CREATE FUNCTION `fn_generate_kode_peminjaman`() RETURNS VARCHAR(25)
    READS SQL DATA
BEGIN
    DECLARE v_urut INT DEFAULT 0;
    SELECT COUNT(*) + 1 INTO v_urut
      FROM `peminjaman` WHERE DATE(`created_at`) = CURDATE();
    RETURN CONCAT('PJM-', DATE_FORMAT(CURDATE(), '%Y%m%d'), '-', LPAD(v_urut, 4, '0'));
END$$


-- =====================================================================
-- 4. TRIGGER
-- =====================================================================

-- ---------------------------------------------------------------------
-- Stok tersedia tidak boleh negatif dan tidak boleh melebihi stok fisik.
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS `trg_alat_before_update`$$
CREATE TRIGGER `trg_alat_before_update`
BEFORE UPDATE ON `alat` FOR EACH ROW
BEGIN
    IF NEW.`stok_tersedia` < 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Stok tersedia tidak boleh kurang dari 0';
    END IF;
    IF NEW.`stok_tersedia` > NEW.`stok` THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Stok tersedia tidak boleh melebihi stok fisik';
    END IF;
END$$

-- ---------------------------------------------------------------------
-- Saat alat baru ditambahkan, stok_tersedia mengikuti stok fisik.
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS `trg_alat_before_insert`$$
CREATE TRIGGER `trg_alat_before_insert`
BEFORE INSERT ON `alat` FOR EACH ROW
BEGIN
    IF NEW.`stok_tersedia` = 0 AND NEW.`stok` > 0 THEN
        SET NEW.`stok_tersedia` = NEW.`stok`;
    END IF;
END$$

-- ---------------------------------------------------------------------
-- Detail peminjaman dibuat  ->  stok tersedia otomatis berkurang
-- (alat "dikunci" sejak pengajuan agar tidak terjadi double booking).
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS `trg_detail_after_insert`$$
CREATE TRIGGER `trg_detail_after_insert`
AFTER INSERT ON `detail_peminjaman` FOR EACH ROW
BEGIN
    UPDATE `alat`
       SET `stok_tersedia` = `stok_tersedia` - NEW.`jumlah`
     WHERE `id` = NEW.`id_alat`;
END$$

-- ---------------------------------------------------------------------
-- Detail dihapus (pembatalan) -> stok dikembalikan.
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS `trg_detail_after_delete`$$
CREATE TRIGGER `trg_detail_after_delete`
AFTER DELETE ON `detail_peminjaman` FOR EACH ROW
BEGIN
    UPDATE `alat`
       SET `stok_tersedia` = LEAST(`stok`, `stok_tersedia` + OLD.`jumlah`)
     WHERE `id` = OLD.`id_alat`;
END$$

-- ---------------------------------------------------------------------
-- Perubahan status peminjaman -> sinkronisasi stok.
--   diajukan/disetujui  ->  ditolak / selesai  : stok dikembalikan
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS `trg_peminjaman_after_update`$$
CREATE TRIGGER `trg_peminjaman_after_update`
AFTER UPDATE ON `peminjaman` FOR EACH ROW
BEGIN
    IF OLD.`status` IN ('diajukan','disetujui')
       AND NEW.`status` IN ('ditolak','selesai') THEN
        UPDATE `alat` a
          INNER JOIN `detail_peminjaman` d ON d.`id_alat` = a.`id`
           SET a.`stok_tersedia` = LEAST(a.`stok`, a.`stok_tersedia` + d.`jumlah`)
         WHERE d.`id_peminjaman` = NEW.`id`;
    END IF;
END$$

-- ---------------------------------------------------------------------
-- Audit trail otomatis: setiap user baru tercatat di log aktifitas.
-- ---------------------------------------------------------------------
DROP TRIGGER IF EXISTS `trg_user_after_insert`$$
CREATE TRIGGER `trg_user_after_insert`
AFTER INSERT ON `user` FOR EACH ROW
BEGIN
    INSERT INTO `log_aktifitas` (`id_user`, `modul`, `aksi`, `keterangan`)
    VALUES (NEW.`id`, 'user', 'tambah',
            CONCAT('User baru dibuat: ', NEW.`username`, ' (', NEW.`role`, ')'));
END$$


-- =====================================================================
-- 5. STORED PROCEDURE
-- =====================================================================

-- ---------------------------------------------------------------------
-- sp_ajukan_peminjaman
-- Input  : id peminjam, id alat, jumlah, tanggal pinjam & jatuh tempo,
--          keperluan
-- Proses : validasi stok -> insert header -> insert detail (COMMIT),
--          jika ada kegagalan seluruh transaksi di-ROLLBACK
-- Output : p_id_peminjaman (0 bila gagal), p_pesan
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_ajukan_peminjaman`$$
CREATE PROCEDURE `sp_ajukan_peminjaman`(
    IN  p_id_user        INT,
    IN  p_id_alat        INT,
    IN  p_jumlah         INT,
    IN  p_tgl_pinjam     DATE,
    IN  p_tgl_kembali    DATE,
    IN  p_keperluan      TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    OUT p_id_peminjaman  INT,
    OUT p_pesan          VARCHAR(255)
)
BEGIN
    DECLARE v_tersedia INT DEFAULT 0;
    DECLARE v_kode     VARCHAR(25);

    -- Handler: apapun error SQL-nya, batalkan seluruh transaksi.
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_id_peminjaman = 0;
        SET p_pesan = 'Transaksi dibatalkan (rollback): terjadi kesalahan database';
    END;

    IF p_jumlah <= 0 THEN
        SET p_id_peminjaman = 0;
        SET p_pesan = 'Jumlah pinjam minimal 1';
    ELSEIF p_tgl_kembali < p_tgl_pinjam THEN
        SET p_id_peminjaman = 0;
        SET p_pesan = 'Tanggal kembali tidak boleh sebelum tanggal pinjam';
    ELSE
        START TRANSACTION;

        -- Kunci baris alat agar stok tidak diserobot transaksi lain.
        SELECT `stok_tersedia` INTO v_tersedia
          FROM `alat` WHERE `id` = p_id_alat FOR UPDATE;

        IF v_tersedia IS NULL THEN
            ROLLBACK;
            SET p_id_peminjaman = 0;
            SET p_pesan = 'Alat tidak ditemukan';
        ELSEIF v_tersedia < p_jumlah THEN
            ROLLBACK;
            SET p_id_peminjaman = 0;
            SET p_pesan = CONCAT('Stok tidak mencukupi. Tersedia: ', v_tersedia);
        ELSE
            SET v_kode = fn_generate_kode_peminjaman();

            INSERT INTO `peminjaman`
                (`kode_peminjaman`, `id_user`, `tgl_pinjam`,
                 `tgl_harus_kembali`, `keperluan`, `status`)
            VALUES
                (v_kode, p_id_user, p_tgl_pinjam,
                 p_tgl_kembali, p_keperluan, 'diajukan');

            SET p_id_peminjaman = LAST_INSERT_ID();

            -- TRIGGER trg_detail_after_insert akan mengurangi stok.
            INSERT INTO `detail_peminjaman` (`id_peminjaman`, `id_alat`, `jumlah`)
            VALUES (p_id_peminjaman, p_id_alat, p_jumlah);

            COMMIT;
            SET p_pesan = CONCAT('Pengajuan berhasil dengan kode ', v_kode);
        END IF;
    END IF;
END$$

-- ---------------------------------------------------------------------
-- sp_setujui_peminjaman
-- Input  : id peminjaman, id petugas, keputusan (1=setuju/0=tolak), catatan
-- Proses : ubah status; bila ditolak TRIGGER mengembalikan stok
-- Output : p_pesan
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_setujui_peminjaman`$$
CREATE PROCEDURE `sp_setujui_peminjaman`(
    IN  p_id_peminjaman INT,
    IN  p_id_petugas    INT,
    IN  p_setuju        TINYINT,
    IN  p_catatan       TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    OUT p_pesan         VARCHAR(255)
)
BEGIN
    DECLARE v_status VARCHAR(20);

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_pesan = 'Transaksi dibatalkan (rollback): terjadi kesalahan database';
    END;

    START TRANSACTION;

    SELECT `status` INTO v_status
      FROM `peminjaman` WHERE `id` = p_id_peminjaman FOR UPDATE;

    IF v_status IS NULL THEN
        ROLLBACK;
        SET p_pesan = 'Data peminjaman tidak ditemukan';
    ELSEIF v_status <> 'diajukan' THEN
        ROLLBACK;
        SET p_pesan = CONCAT('Peminjaman sudah berstatus ', v_status);
    ELSE
        UPDATE `peminjaman`
           SET `status`      = IF(p_setuju = 1, 'disetujui', 'ditolak'),
               `id_petugas`  = p_id_petugas,
               `tgl_approve` = NOW(),
               `catatan`     = p_catatan
         WHERE `id` = p_id_peminjaman;

        INSERT INTO `log_aktifitas` (`id_user`, `modul`, `aksi`, `keterangan`)
        VALUES (p_id_petugas, 'peminjaman', IF(p_setuju = 1, 'approve', 'tolak'),
                CONCAT('Peminjaman #', p_id_peminjaman, ' ',
                       IF(p_setuju = 1, 'disetujui', 'ditolak')));

        COMMIT;
        SET p_pesan = IF(p_setuju = 1, 'Peminjaman disetujui', 'Peminjaman ditolak');
    END IF;
END$$

-- ---------------------------------------------------------------------
-- sp_proses_pengembalian
-- Input  : id peminjaman, id petugas, tanggal kembali, kondisi, catatan
-- Proses : hitung keterlambatan & denda (fn_hitung_denda), simpan
--          pengembalian, set status selesai (TRIGGER mengembalikan stok)
-- Output : p_denda, p_pesan
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_proses_pengembalian`$$
CREATE PROCEDURE `sp_proses_pengembalian`(
    IN  p_id_peminjaman INT,
    IN  p_id_petugas    INT,
    IN  p_tgl_kembali   DATE,
    IN  p_kondisi       VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    IN  p_catatan       TEXT        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    OUT p_denda         DECIMAL(12,2),
    OUT p_pesan         VARCHAR(255)
)
BEGIN
    DECLARE v_status  VARCHAR(20);
    DECLARE v_jatuh   DATE;
    DECLARE v_telat   INT DEFAULT 0;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_denda = 0;
        SET p_pesan = 'Transaksi dibatalkan (rollback): terjadi kesalahan database';
    END;

    START TRANSACTION;

    SELECT `status`, `tgl_harus_kembali` INTO v_status, v_jatuh
      FROM `peminjaman` WHERE `id` = p_id_peminjaman FOR UPDATE;

    IF v_status IS NULL THEN
        ROLLBACK;
        SET p_denda = 0;
        SET p_pesan = 'Data peminjaman tidak ditemukan';
    ELSEIF v_status <> 'disetujui' THEN
        ROLLBACK;
        SET p_denda = 0;
        SET p_pesan = 'Hanya peminjaman berstatus disetujui yang dapat dikembalikan';
    ELSE
        SET v_telat = fn_hitung_terlambat(v_jatuh, p_tgl_kembali);
        SET p_denda = fn_hitung_denda(v_jatuh, p_tgl_kembali);

        INSERT INTO `pengembalian`
            (`id_peminjaman`, `id_petugas`, `tgl_kembali`,
             `terlambat_hari`, `denda`, `kondisi_alat`, `catatan`)
        VALUES
            (p_id_peminjaman, p_id_petugas, p_tgl_kembali,
             v_telat, p_denda, p_kondisi, p_catatan);

        UPDATE `detail_peminjaman`
           SET `jumlah_kembali` = `jumlah`
         WHERE `id_peminjaman` = p_id_peminjaman;

        -- TRIGGER trg_peminjaman_after_update mengembalikan stok.
        UPDATE `peminjaman` SET `status` = 'selesai' WHERE `id` = p_id_peminjaman;

        INSERT INTO `log_aktifitas` (`id_user`, `modul`, `aksi`, `keterangan`)
        VALUES (p_id_petugas, 'pengembalian', 'kembali',
                CONCAT('Pengembalian peminjaman #', p_id_peminjaman,
                       ', telat ', v_telat, ' hari, denda ', p_denda));

        COMMIT;
        SET p_pesan = CONCAT('Pengembalian berhasil. Terlambat ', v_telat,
                             ' hari, denda Rp ', FORMAT(p_denda, 0));
    END IF;
END$$

-- ---------------------------------------------------------------------
-- sp_laporan_peminjaman
-- Input  : rentang tanggal dan status ('' = semua)
-- Output : result set laporan siap cetak
-- ---------------------------------------------------------------------
-- Catatan: parameter string diberi CHARACTER SET/COLLATE eksplisit.
-- Tanpa ini, parameter mewarisi collation bawaan server (pada MySQL 8:
-- utf8mb4_0900_ai_ci) sehingga perbandingan `status` = p_status bentrok
-- dengan collation tabel (utf8mb4_general_ci) dan memicu galat
-- "Illegal mix of collations".
DROP PROCEDURE IF EXISTS `sp_laporan_peminjaman`$$
CREATE PROCEDURE `sp_laporan_peminjaman`(
    IN p_dari   DATE,
    IN p_sampai DATE,
    IN p_status VARCHAR(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci
)
BEGIN
    SELECT * FROM `v_peminjaman_lengkap`
     WHERE `tgl_pinjam` BETWEEN p_dari AND p_sampai
       AND (p_status = '' OR `status` = p_status)
     ORDER BY `tgl_pinjam` DESC, `id` DESC;
END$$

-- ---------------------------------------------------------------------
-- sp_statistik_dashboard : angka ringkas untuk halaman dashboard
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_statistik_dashboard`$$
CREATE PROCEDURE `sp_statistik_dashboard`()
BEGIN
    SELECT
        (SELECT COUNT(*) FROM `alat`)                                  AS `total_alat`,
        (SELECT COUNT(*) FROM `user` WHERE `status` = 'aktif')         AS `total_user`,
        (SELECT COUNT(*) FROM `kategori`)                              AS `total_kategori`,
        (SELECT COUNT(*) FROM `peminjaman` WHERE `status` = 'diajukan')  AS `menunggu`,
        (SELECT COUNT(*) FROM `peminjaman` WHERE `status` = 'disetujui') AS `dipinjam`,
        (SELECT COUNT(*) FROM `peminjaman` WHERE `status` = 'selesai')   AS `selesai`,
        (SELECT COALESCE(SUM(`denda`),0) FROM `pengembalian`)          AS `total_denda`;
END$$

DELIMITER ;


-- =====================================================================
-- 6. DATA AWAL (SEED)
-- =====================================================================

INSERT INTO `pengaturan` (`kunci`, `nilai`, `keterangan`) VALUES
('denda_per_hari', '5000',                    'Tarif denda keterlambatan per hari (Rupiah)'),
('nama_instansi',  'SMK Negeri 1 Indonesia',  'Nama instansi pada kop laporan'),
('maks_hari_pinjam', '7',                     'Batas maksimal lama peminjaman (hari)');

INSERT INTO `kategori` (`kode_kategori`, `nama_kategori`, `keterangan`) VALUES
('KTG-001', 'Elektronik',    'Peralatan elektronik dan pengukuran'),
('KTG-002', 'Perkakas',      'Perkakas tangan dan bengkel'),
('KTG-003', 'Jaringan',      'Peralatan instalasi jaringan komputer'),
('KTG-004', 'Multimedia',    'Peralatan dokumentasi dan presentasi');

-- Password untuk SEMUA akun demo di bawah ini: admin123 / petugas123 / peminjam123
-- (hash dihasilkan dengan password_hash(..., PASSWORD_DEFAULT))
INSERT INTO `user` (`username`, `password`, `nama`, `email`, `no_hp`, `role`, `status`) VALUES
('admin',    '$2y$10$5b8cpaP2/YhrclecSvDFCOF8JvCsetmTSmm6uFRgajIPmRx4NP5.S', 'Administrator',  'admin@sekolah.sch.id',    '081200000001', 'admin',    'aktif'),
('petugas',  '$2y$10$erqs6DXvyW.QebmqP4o/hOWU2EXZcARFCP33tX/a.4wFAS/UwZV3q', 'Budi Petugas',   'petugas@sekolah.sch.id',  '081200000002', 'petugas',  'aktif'),
('peminjam', '$2y$10$DtpjXc.ilcaWq76d/B5Y0eI97kUBz7jwX/RpT3.QewrqDiwUGbmo2', 'Siti Peminjam',  'siti@sekolah.sch.id',     '081200000003', 'peminjam', 'aktif'),
('rudi',     '$2y$10$DtpjXc.ilcaWq76d/B5Y0eI97kUBz7jwX/RpT3.QewrqDiwUGbmo2', 'Rudi Hartono',   'rudi@sekolah.sch.id',     '081200000004', 'peminjam', 'aktif');

INSERT INTO `alat` (`kode_alat`, `nama_alat`, `id_kategori`, `merk`, `spesifikasi`, `kondisi`, `stok`, `stok_tersedia`, `lokasi`) VALUES
('ALT-001', 'Multimeter Digital', 1, 'Sanwa',   'CD800a, true RMS',          'baik', 10, 10, 'Lab RPL - Rak A1'),
('ALT-002', 'Osiloskop',          1, 'Rigol',   'DS1054Z 50MHz 4 channel',   'baik',  4,  4, 'Lab RPL - Rak A2'),
('ALT-003', 'Solder Station',     2, 'Hakko',   'FX-888D 70W',               'baik',  8,  8, 'Bengkel - Rak B1'),
('ALT-004', 'Obeng Set',          2, 'Tekiro',  '32 in 1 presisi',           'baik', 15, 15, 'Bengkel - Rak B2'),
('ALT-005', 'Crimping Tool',      3, 'AMP',     'RJ45 / RJ11',               'baik', 12, 12, 'Lab Jaringan - Rak C1'),
('ALT-006', 'LAN Tester',         3, 'NetTool', 'RJ45 + RJ11 dengan remote', 'baik',  6,  6, 'Lab Jaringan - Rak C1'),
('ALT-007', 'Switch 24 Port',     3, 'Cisco',   'SG250-24 managed',          'baik',  3,  3, 'Lab Jaringan - Rak C2'),
('ALT-008', 'Proyektor',          4, 'Epson',   'EB-X51 3800 lumens',        'baik',  5,  5, 'Ruang Media'),
('ALT-009', 'Kamera DSLR',        4, 'Canon',   'EOS 800D + lensa kit',      'baik',  2,  2, 'Ruang Media'),
('ALT-010', 'Tripod',             4, 'Takara',  'ECO-193A tinggi 1.5m',      'baik',  7,  7, 'Ruang Media');
