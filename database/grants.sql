-- alasyari_system: GRANT / REVOKE user aplikasi (bukan root).
-- Jalankan sebagai admin DB:
--   mysql -u root < database/grants.sql
-- Ganti password placeholder sebelum dipakai produksi.

CREATE USER IF NOT EXISTS 'alasyari_app'@'localhost' IDENTIFIED BY 'ganti-password-ini';

-- GRANT: baca semua tabel, tulis data, eksekusi procedure/function.
GRANT SELECT, INSERT, UPDATE, DELETE ON alasyari_system.* TO 'alasyari_app'@'localhost';
GRANT EXECUTE ON alasyari_system.* TO 'alasyari_app'@'localhost';

-- REVOKE: hapus hak DELETE tingkat database, lalu beri hanya tabel transaksi.
-- Efek: app tidak bisa DELETE users/guru/siswa/kelas/pelajaran (master aman).
REVOKE DELETE ON alasyari_system.* FROM 'alasyari_app'@'localhost';
GRANT DELETE ON alasyari_system.agenda_kelas TO 'alasyari_app'@'localhost';
GRANT DELETE ON alasyari_system.absensi_siswa TO 'alasyari_app'@'localhost';
GRANT DELETE ON alasyari_system.nilai_harian TO 'alasyari_app'@'localhost';
GRANT DELETE ON alasyari_system.point_log TO 'alasyari_app'@'localhost';

FLUSH PRIVILEGES;

-- Bukti: SHOW GRANTS FOR 'alasyari_app'@'localhost';