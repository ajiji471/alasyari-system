-- alasyari_system: GRANT / REVOKE user aplikasi (bukan root).
-- Jalankan sebagai admin DB:
--   mysql -u root < database/grants.sql
-- Ganti password placeholder sebelum dipakai produksi.

CREATE USER IF NOT EXISTS 'alasyari_app'@'localhost' IDENTIFIED BY 'ganti-password-ini';

-- GRANT: baca semua tabel, tulis data transaksi, eksekusi procedure/function.
GRANT SELECT, INSERT, UPDATE, DELETE ON alasyari_system.* TO 'alasyari_app'@'localhost';
GRANT EXECUTE ON alasyari_system.* TO 'alasyari_app'@'localhost';

-- REVOKE: hapus hak DELETE tingkat database, lalu beri hanya tabel transaksi.
-- Efek: app tidak bisa DELETE siswa/kelas/mapel/users (master aman).
REVOKE DELETE ON alasyari_system.* FROM 'alasyari_app'@'localhost';
GRANT DELETE ON alasyari_system.nilai TO 'alasyari_app'@'localhost';
GRANT DELETE ON alasyari_system.absensi TO 'alasyari_app'@'localhost';

FLUSH PRIVILEGES;

-- Bukti: SHOW GRANTS FOR 'alasyari_app'@'localhost';