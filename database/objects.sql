-- alasyari_system: objek SQL (fitur 3 nilai, fitur 4 absensi + rekap)
-- Impor setelah schema.sql + seed.sql:
--   mysql -u root alasyari_system < database/objects.sql
-- Idempoten: DROP IF EXISTS lalu CREATE.

DELIMITER //

-- Function: huruf mutu nilai
DROP FUNCTION IF EXISTS fn_status_nilai//
CREATE FUNCTION fn_status_nilai(p_nilai DECIMAL(5,2))
RETURNS CHAR(1)
DETERMINISTIC
BEGIN
    IF p_nilai >= 90 THEN RETURN 'A';
    ELSEIF p_nilai >= 80 THEN RETURN 'B';
    ELSEIF p_nilai >= 70 THEN RETURN 'C';
    ELSEIF p_nilai >= 60 THEN RETURN 'D';
    ELSE RETURN 'E';
    END IF;
END//

-- Procedure: input nilai dengan validasi di sisi database
DROP PROCEDURE IF EXISTS sp_tambah_nilai//
CREATE PROCEDURE sp_tambah_nilai(
    IN p_siswa_id INT,
    IN p_mapel_id INT,
    IN p_nilai DECIMAL(5,2),
    IN p_tanggal DATE
)
BEGIN
    IF NOT EXISTS (SELECT 1 FROM siswa WHERE id = p_siswa_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Siswa tidak ditemukan.';
    END IF;
    IF NOT EXISTS (SELECT 1 FROM mapel WHERE id = p_mapel_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Mata pelajaran tidak ditemukan.';
    END IF;
    IF p_nilai IS NULL OR p_nilai < 0 OR p_nilai > 100 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Nilai harus antara 0 sampai 100.';
    END IF;
    IF p_tanggal IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tanggal nilai wajib diisi.';
    END IF;

    INSERT INTO nilai (siswa_id, mapel_id, nilai, tanggal, created_at)
    VALUES (p_siswa_id, p_mapel_id, p_nilai, p_tanggal, NOW());
END//

-- Trigger: audit setiap perubahan nilai
DROP TRIGGER IF EXISTS trg_nilai_ai//
CREATE TRIGGER trg_nilai_ai AFTER INSERT ON nilai
FOR EACH ROW
BEGIN
    INSERT INTO nilai_audit (nilai_id, aksi, nilai_lama, nilai_baru, waktu)
    VALUES (NEW.id, 'INSERT', NULL, NEW.nilai, NOW());
END//

DROP TRIGGER IF EXISTS trg_nilai_au//
CREATE TRIGGER trg_nilai_au AFTER UPDATE ON nilai
FOR EACH ROW
BEGIN
    INSERT INTO nilai_audit (nilai_id, aksi, nilai_lama, nilai_baru, waktu)
    VALUES (NEW.id, 'UPDATE', OLD.nilai, NEW.nilai, NOW());
END//

DROP TRIGGER IF EXISTS trg_nilai_ad//
CREATE TRIGGER trg_nilai_ad AFTER DELETE ON nilai
FOR EACH ROW
BEGIN
    INSERT INTO nilai_audit (nilai_id, aksi, nilai_lama, nilai_baru, waktu)
    VALUES (OLD.id, 'DELETE', OLD.nilai, NULL, NOW());
END//

-- Procedure: simpan absensi (validasi + upsert per siswa per tanggal)
DROP PROCEDURE IF EXISTS sp_simpan_absensi//
CREATE PROCEDURE sp_simpan_absensi(
    IN p_siswa_id INT,
    IN p_tanggal DATE,
    IN p_status VARCHAR(1),
    IN p_keterangan VARCHAR(255)
)
BEGIN
    IF NOT EXISTS (SELECT 1 FROM siswa WHERE id = p_siswa_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Siswa tidak ditemukan.';
    END IF;
    IF p_tanggal IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tanggal absensi wajib diisi.';
    END IF;
    IF p_status IS NULL OR p_status NOT IN ('H','S','I','A') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Status harus H, S, I, atau A.';
    END IF;

    INSERT INTO absensi (siswa_id, tanggal, status, keterangan, created_at)
    VALUES (p_siswa_id, p_tanggal, p_status, p_keterangan, NOW())
    ON DUPLICATE KEY UPDATE
        status = p_status,
        keterangan = p_keterangan,
        updated_at = NOW();
END//

DELIMITER ;

-- VIEW: rekap nilai per siswa (COUNT, SUM, AVG, MAX, MIN + JOIN)
CREATE OR REPLACE VIEW v_rekap_nilai AS
SELECT
    s.id            AS siswa_id,
    s.nis           AS nis,
    s.nama          AS nama_siswa,
    s.kelas_id      AS kelas_id,
    k.nama          AS nama_kelas,
    COUNT(n.id)     AS jumlah_nilai,
    COALESCE(SUM(n.nilai), 0)          AS total_nilai,
    COALESCE(ROUND(AVG(n.nilai), 2), 0) AS rata_nilai,
    MAX(n.nilai)    AS nilai_tertinggi,
    MIN(n.nilai)    AS nilai_terendah
FROM siswa s
JOIN kelas k ON k.id = s.kelas_id
LEFT JOIN nilai n ON n.siswa_id = s.id
GROUP BY s.id, s.nis, s.nama, s.kelas_id, k.nama;

-- VIEW: rekap absensi per siswa (SUM kondisi + COUNT + JOIN)
CREATE OR REPLACE VIEW v_rekap_absensi AS
SELECT
    s.id       AS siswa_id,
    s.nis      AS nis,
    s.nama     AS nama_siswa,
    s.kelas_id AS kelas_id,
    k.nama     AS nama_kelas,
    COUNT(a.id)               AS total_absensi,
    COALESCE(SUM(a.status = 'H'), 0) AS hadir,
    COALESCE(SUM(a.status = 'S'), 0) AS sakit,
    COALESCE(SUM(a.status = 'I'), 0) AS izin,
    COALESCE(SUM(a.status = 'A'), 0) AS alpa
FROM siswa s
JOIN kelas k ON k.id = s.kelas_id
LEFT JOIN absensi a ON a.siswa_id = s.id
GROUP BY s.id, s.nis, s.nama, s.kelas_id, k.nama;