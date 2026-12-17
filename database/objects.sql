-- ============================================================================
-- alasyari_system : Obyek SQL lanjutan
-- Berisi: FUNCTION, PROCEDURE, TRIGGER, INDEX, VIEW, dan contoh pemanggilan.
--
-- Seluruh nama kolom/tabel mengikuti schema di .doc/spec-environment-deploy/upload/alasyari_system.sql
-- agar aman diimpor berurutan (database > schema > seed > objects).
--
-- Menjalankan (via MySQL/MariaDB CLI):
--   mysql -u root alasyari_system < database/objects.sql
--
-- Catatan: object berikut bersifat idempotent (DROP ... IF EXISTS diulang).
-- ============================================================================

SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------------
-- 1) VIEW : rekap perolehan poin per kelas per siswa (JOIN + SUM + subquery)
--    Menggunakan tabel  kelas, siswa, point_log, tahun_ajaran.
-- ---------------------------------------------------------------------------
DROP VIEW IF EXISTS `v_rekap_poin_kelas`;

CREATE VIEW `v_rekap_poin_kelas` AS
SELECT
    k.id   AS kelas_id,
    k.tingkat,
    s.id   AS siswa_id,
    s.nis,
    s.nama AS nama_siswa,
    ta.id  AS tahun_ajaran_id,
    ta.nama AS tahun_ajaran,
    COALESCE(SUM(CASE WHEN pl.dibatalkan = 0 THEN pl.nilai ELSE 0 END), 0) AS total_poin,
    COUNT(pl.id) AS jumlah_catatan_poin
FROM kelas k
JOIN siswa s          ON s.kelas_id  = k.id
LEFT JOIN tahun_ajaran ta ON ta.aktif = 1
LEFT JOIN point_log pl ON pl.target_id = s.id
                      AND pl.target_type = 'siswa'
                      AND pl.tahun_ajaran_id = ta.id
GROUP BY k.id, k.tingkat, s.id, s.nis, s.nama, ta.id, ta.nama;

-- ---------------------------------------------------------------------------
-- 2) PROCEDURE : rekap absensi per kelas per tanggal (JOIN + GROUP BY + COUNT)
-- ---------------------------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_rekap_absensi_kelas`;

DELIMITER //
CREATE PROCEDURE `sp_rekap_absensi_kelas`(
    IN  p_kelas_id BIGINT UNSIGNED,
    IN  p_tanggal  DATE
)
BEGIN
    -- Validasi: kelas harus ada.
    IF (SELECT COUNT(*) FROM kelas WHERE id = p_kelas_id) = 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'kelas_id tidak ditemukan';
    END IF;

    SELECT
        ag.kelas_id      AS kelas_id,
        ag.tanggal       AS tanggal,
        a.siswa_id,
        s.nis,
        s.nama           AS nama_siswa,
        a.status
    FROM agenda_kelas ag
    JOIN absensi_siswa a ON a.agenda_id = ag.id
    JOIN siswa s         ON s.id = a.siswa_id
    WHERE ag.kelas_id = p_kelas_id
      AND ag.tanggal  = p_tanggal
    ORDER BY s.nama;

    SELECT
        a.status,
        COUNT(*) AS jumlah
    FROM agenda_kelas ag
    JOIN absensi_siswa a ON a.agenda_id = ag.id
    WHERE ag.kelas_id = p_kelas_id
      AND ag.tanggal  = p_tanggal
    GROUP BY a.status;
END //
DELIMITER ;

-- ---------------------------------------------------------------------------
-- 3) PROCEDURE : tambah / ubah nilai harian (input + validasi) --> memanggil
--    FUNCTION fn_total_poin_siswa di bagian akhir sebagai contoh pemanggilan.
-- ---------------------------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_tambah_nilai_harian`;

DELIMITER //
CREATE PROCEDURE `sp_tambah_nilai_harian`(
    IN  p_agenda_id BIGINT UNSIGNED,
    IN  p_siswa_id  BIGINT UNSIGNED,
    IN  p_nilai     DECIMAL(5,2),
    IN  p_catatan   VARCHAR(255)
)
BEGIN
    DECLARE v_agenda_ok INT DEFAULT 0;
    DECLARE v_siswa_ok  INT DEFAULT 0;
    DECLARE v_ada       INT DEFAULT 0;

    -- Validasi : agenda & siswa harus ada.
    SELECT COUNT(*) INTO v_agenda_ok FROM agenda_kelas WHERE id = p_agenda_id;
    SELECT COUNT(*) INTO v_siswa_ok  FROM siswa       WHERE id = p_siswa_id;

    IF v_agenda_ok = 0 OR v_siswa_ok = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'agenda_id atau siswa_id tidak valid';
    END IF;

    -- Validasi : rentang nilai.
    IF p_nilai IS NULL OR p_nilai < 0 OR p_nilai > 100 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nilai harus antara 0 dan 100';
    END IF;

    -- Data sudah ada -> UPDATE, selain itu -> INSERT.
    SELECT COUNT(*) INTO v_ada
    FROM nilai_harian
    WHERE agenda_id = p_agenda_id AND siswa_id = p_siswa_id;

    IF v_ada > 0 THEN
        UPDATE nilai_harian
           SET nilai = p_nilai, catatan = p_catatan
         WHERE agenda_id = p_agenda_id AND siswa_id = p_siswa_id;
    ELSE
        INSERT INTO nilai_harian (agenda_id, siswa_id, nilai, catatan)
        VALUES (p_agenda_id, p_siswa_id, p_nilai, p_catatan);
    END IF;
END //
DELIMITER ;

-- ---------------------------------------------------------------------------
-- 4) FUNCTION : total poin siswa (SUM + JOIN + filter tahun aktif)
-- ---------------------------------------------------------------------------
DROP FUNCTION IF EXISTS `fn_total_poin_siswa`;

DELIMITER //
CREATE FUNCTION `fn_total_poin_siswa`(p_siswa_id BIGINT UNSIGNED)
RETURNS INT
READS SQL DATA
BEGIN
    DECLARE v_total INT;

    SELECT COALESCE(SUM(pl.nilai), 0)
      INTO v_total
    FROM point_log pl
    JOIN tahun_ajaran ta ON ta.id = pl.tahun_ajaran_id
    WHERE pl.target_type   = 'siswa'
      AND pl.target_id     = p_siswa_id
      AND pl.dibatalkan    = 0
      AND ta.aktif         = 1;

    RETURN v_total;
END //
DELIMITER ;

-- ---------------------------------------------------------------------------
-- 5) TRIGGER : audit log pada penyisipan nilai harian
-- ---------------------------------------------------------------------------
DROP TRIGGER IF EXISTS `trg_nilai_harian_after_insert`;

DELIMITER //
CREATE TRIGGER `trg_nilai_harian_after_insert`
AFTER INSERT ON `nilai_harian`
FOR EACH ROW
BEGIN
    INSERT INTO activity_log (user_id, aksi, entitas, entitas_id, detail)
    VALUES (NULL, 'insert', 'nilai_harian', NEW.id,
            CONCAT('nilai=', NEW.nilai,
                   ' siswa=', NEW.siswa_id,
                   ' agenda=', NEW.agenda_id));
END //
DELIMITER ;

-- ---------------------------------------------------------------------------
-- 6) INDEX : percepat pelaporan nilai harian (agenda, siswa, nilai)
--    NOTE: idx_nilai_siswa + idx_nilai_harian_laporan dibuat paralel di DB
--    lokal; bagian ini aman diulang dengan CHECK/conditional guard.
-- ---------------------------------------------------------------------------
SET @has_idx := (SELECT COUNT(*) FROM information_schema.STATISTICS
                 WHERE TABLE_SCHEMA = DATABASE()
                   AND TABLE_NAME   = 'nilai_harian'
                   AND INDEX_NAME   = 'idx_nilai_harian_laporan');

SET @iquery := IF(@has_idx = 0,
    'ALTER TABLE nilai_harian ADD INDEX idx_nilai_harian_laporan (agenda_id, siswa_id, nilai)',
    'SELECT 1');
PREPARE st FROM @iquery; EXECUTE st; DEALLOCATE PREPARE st;

-- ============================================================================
-- CONTOH PEMANGGILAN (sesuaikan nilai sesuai data aktual)
-- ============================================================================

-- 7a) Memanggil FUNCTION
-- SELECT fn_total_poin_siswa(1) AS total_poin_siswa_1;

-- 7b) Memanggil PROCEDURE valid (rekap absensi kelas 2 pada 2026-11-30)
-- CALL sp_rekap_absensi_kelas(2, '2026-11-30');

-- 7c) Memanggil PROCEDURE input + validasi (insert nilai baru)
-- CALL sp_tambah_nilai_harian(13, 2, 85, 'uji trigger');

-- 7d) Contoh kueri berkelompok (klausa WHERE berkelompok + agregasi)
--     IN / BETWEEN / LIKE / AND / OR  serta  SUM, COUNT, AVG, GROUP BY
-- SELECT k.tingkat,
--        COUNT(DISTINCT s.id)                          AS jumlah_siswa,
--        SUM(CASE WHEN n.nilai BETWEEN 75 AND 100 THEN 1 ELSE 0 END) AS tuntas,
--        AVG(n.nilai)                                  AS rata_rata
-- FROM kelas k
-- JOIN siswa s
--   ON s.kelas_id = k.id
--   AND s.aktif = 1
-- LEFT JOIN nilai_harian n
--   ON n.siswa_id = s.id
--  AND n.agenda_id IN (1,3,5,11)
--  AND (k.tingkat IN (7,8,9) OR k.tingkat = 9)       -- contoh IN / OR
--  AND s.nama NOT LIKE '%TEST%'                        -- contoh NOT LIKE
-- GROUP BY k.tingkat;