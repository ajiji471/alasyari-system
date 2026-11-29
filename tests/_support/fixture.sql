-- Fixture test deterministik untuk skema KBC (DB terpisah alasyari_system_test).
-- Akun: admin/admin123, guru1/guru123, wali1/wali123, murid1/murid123.

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE activity_log;
TRUNCATE TABLE point_log;
TRUNCATE TABLE ranking_harian;
TRUNCATE TABLE nilai_harian;
TRUNCATE TABLE absensi_siswa;
TRUNCATE TABLE agenda_kelas;
TRUNCATE TABLE absensi_guru_harian;
TRUNCATE TABLE qr_token;
TRUNCATE TABLE jadwal;
TRUNCATE TABLE wali_siswa;
TRUNCATE TABLE wali;
TRUNCATE TABLE siswa;
TRUNCATE TABLE guru;
TRUNCATE TABLE pelajaran;
TRUNCATE TABLE kelas;
TRUNCATE TABLE tahun_ajaran;
TRUNCATE TABLE users;
TRUNCATE TABLE pengaturan;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO users (id, username, password_hash, role, is_super_admin, is_active) VALUES
(1, 'admin', '$2y$12$pYkYKJpO1b9NYFrCGnK3QOKBdGsI4G9K2LRB6Egz6WcezO3MtWkxm', 'admin', 1, 1),
(2, 'guru1', '$2y$12$z5RnJaDd2KniwCcWbOYDMuoKy7SJYL7/he9GWEJgORABuUUSrKxcC', 'guru', 0, 1),
(3, 'wali1', '$2y$12$jSN4jftKws6kdB4eV3Ng2u9wZ7ljE/mnPt.NVwwBj4aCdL7t/717y', 'wali', 0, 1),
(4, 'murid1', '$2y$12$TFc9ZXHNvj3dzwk.c0W4TuuTrLle2Tudtld/SK3BHNJDUt28pE7bi', 'murid', 0, 1),
(5, 'nonaktif', '$2y$12$z5RnJaDd2KniwCcWbOYDMuoKy7SJYL7/he9GWEJgORABuUUSrKxcC', 'guru', 0, 0),
(6, 'murid2', '$2y$12$TFc9ZXHNvj3dzwk.c0W4TuuTrLle2Tudtld/SK3BHNJDUt28pE7bi', 'murid', 0, 1),
(7, 'murid3', '$2y$12$TFc9ZXHNvj3dzwk.c0W4TuuTrLle2Tudtld/SK3BHNJDUt28pE7bi', 'murid', 0, 1),
(8, 'guru2', '$2y$12$z5RnJaDd2KniwCcWbOYDMuoKy7SJYL7/he9GWEJgORABuUUSrKxcC', 'guru', 0, 1),
(9, 'murid4', '$2y$12$TFc9ZXHNvj3dzwk.c0W4TuuTrLle2Tudtld/SK3BHNJDUt28pE7bi', 'murid', 0, 1);

INSERT INTO tahun_ajaran (id, nama, semester, aktif) VALUES (1, '2026/2027', 'ganjil', 1);

INSERT INTO kelas (id, tingkat) VALUES (1, 7), (2, 8), (3, 9);

INSERT INTO guru (id, user_id, nip, nama) VALUES
(1, 2, 'NIP-0001', 'Guru Satu'),
(2, 8, 'NIP-0002', 'Guru Dua');

INSERT INTO siswa (id, user_id, nis, nama, kelas_id, aktif) VALUES
(1, 4, 'T0001', 'Murid Satu', 1, 1),
(2, 6, 'T0002', 'Murid Dua', 2, 1),
(3, 7, 'T0003', 'Murid Tiga', 3, 1),
(4, 9, 'T0004', 'Murid Empat', 1, 1);

INSERT INTO wali (id, user_id, nama) VALUES (1, 3, 'Wali Satu');
INSERT INTO wali_siswa (id, wali_user_id, siswa_id) VALUES (1, 3, 1);

INSERT INTO pelajaran (id, nama) VALUES (1, 'Matematika');

INSERT INTO point_log (id, tahun_ajaran_id, target_type, target_id, jenis, nilai, catatan, created_by, dibatalkan) VALUES
(1, 1, 'siswa', 1, 'siswa_bertanya', 5, 'Aktif bertanya', 2, 0),
(2, 1, 'siswa', 1, 'siswa_sulit_diatur', -5, 'Susah diatur', 2, 0);

INSERT INTO pengaturan (`key`, `value`) VALUES
('poin_siswa_hadir', '3'),
('poin_siswa_bertanya', '5'),
('poin_siswa_maju', '7'),
('poin_siswa_tugas', '4'),
('poin_siswa_tidak_menulis', '-3'),
('poin_siswa_tidur', '-1'),
('poin_siswa_main_hp', '-2'),
('poin_siswa_sulit_diatur', '-5'),
('poin_siswa_bolos', '-5'),
('poin_guru_hadir', '5'),
('poin_guru_peduli', '5'),
('maks_poin_peduli_per_agenda', '3'),
('nilai_min', '0'),
('nilai_max', '100'),
('nama_madrasah', 'MTs Al-Asyari');