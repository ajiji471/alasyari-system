-- Fixture test deterministik (bukan data produksi).
-- Akun: admin / admin123, guru1 / guru123 (bcrypt via password_hash PHP)

INSERT IGNORE INTO users (id, username, password_hash, nama, role, created_at) VALUES
(1, 'admin', '$2y$12$pYkYKJpO1b9NYFrCGnK3QOKBdGsI4G9K2LRB6Egz6WcezO3MtWkxm', 'Administrator', 'admin', NOW()),
(2, 'guru1', '$2y$12$z5RnJaDd2KniwCcWbOYDMuoKy7SJYL7/he9GWEJgORABuUUSrKxcC', 'Guru Satu', 'guru', NOW());

INSERT IGNORE INTO kelas (id, nama, tingkat, created_at) VALUES
(1, '7A', 7, NOW()),
(2, '8A', 8, NOW()),
(3, '9A', 9, NOW());

INSERT IGNORE INTO mapel (id, kode, nama, created_at) VALUES
(1, 'MAT', 'Matematika', NOW()),
(2, 'IPA', 'Ilmu Pengetahuan Alam', NOW()),
(3, 'BIN', 'Bahasa Indonesia', NOW()),
(4, 'BIG', 'Bahasa Inggris', NOW());

INSERT IGNORE INTO siswa (id, nis, nama, jenis_kelamin, kelas_id, tanggal_lahir, alamat, created_at) VALUES
(1, '2024001', 'Ahmad Fauzi', 'L', 1, '2011-03-15', 'Jl. Melati 1', NOW()),
(2, '2024002', 'Ahmad Rizki', 'L', 1, '2011-07-22', 'Jl. Melati 2', NOW()),
(3, '2024003', 'Siti Aminah', 'P', 1, '2011-11-05', 'Jl. Mawar 3', NOW()),
(4, '2024004', 'Budi Santoso', 'L', 2, '2010-01-10', 'Jl. Kenanga 4', NOW()),
(5, '2024005', 'Dewi Lestari', 'P', 2, '2010-06-30', 'Jl. Kenanga 5', NOW()),
(6, '2024006', 'Eko Prasetyo', 'L', 2, '2010-12-18', 'Jl. Anggrek 6', NOW()),
(7, '2024007', 'Fitri Handayani', 'P', 3, '2009-04-09', 'Jl. Anggrek 7', NOW()),
(8, '2024008', 'Gilang Ramadhan', 'L', 3, '2009-09-27', 'Jl. Dahlia 8', NOW());

INSERT IGNORE INTO nilai (id, siswa_id, mapel_id, nilai, tanggal, created_at) VALUES
(1, 1, 1, 85.00, '2026-11-01', NOW()),
(2, 1, 2, 92.50, '2026-11-02', NOW()),
(3, 2, 1, 78.00, '2026-11-01', NOW()),
(4, 3, 3, 88.00, '2026-11-03', NOW()),
(5, 4, 1, 55.00, '2026-11-01', NOW()),
(6, 5, 4, 67.50, '2026-11-04', NOW());

INSERT IGNORE INTO absensi (id, siswa_id, tanggal, status, keterangan, created_at) VALUES
(1, 1, '2026-11-01', 'H', NULL, NOW()),
(2, 2, '2026-11-01', 'H', NULL, NOW()),
(3, 3, '2026-11-01', 'S', 'Demam', NOW()),
(4, 4, '2026-11-01', 'A', NULL, NOW()),
(5, 1, '2026-11-02', 'H', NULL, NOW()),
(6, 2, '2026-11-02', 'I', 'Keperluan keluarga', NOW()),
(7, 5, '2026-11-02', 'H', NULL, NOW()),
(8, 6, '2026-11-02', 'A', NULL, NOW());