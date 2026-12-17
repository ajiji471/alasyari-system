-- ============================================================
-- alasyari-system — skema database (27 tabel)
-- Diperbarui: 2026-11-30
-- MySQL / MariaDB ; charset utf8mb4
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

/*M!999999\- enable the sandbox mode */ 
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;
CREATE TABLE `absensi_guru_harian` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `guru_id` bigint(20) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_scan` time NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_absensi_guru_tanggal` (`guru_id`,`tanggal`),
  KEY `idx_absensi_guru_tanggal` (`tanggal`),
  CONSTRAINT `fk_absensi_guru_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `absensi_siswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `agenda_id` bigint(20) unsigned NOT NULL,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `status` enum('hadir','alpa','izin','sakit','bolos') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_absensi_siswa` (`agenda_id`,`siswa_id`),
  KEY `idx_absensi_siswa_siswa` (`siswa_id`),
  KEY `idx_absensi_siswa_status` (`status`),
  KEY `idx_absensi_dashboard` (`siswa_id`,`status`),
  CONSTRAINT `fk_absensi_siswa_agenda` FOREIGN KEY (`agenda_id`) REFERENCES `agenda_kelas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_absensi_siswa_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `activity_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `aksi` varchar(50) NOT NULL,
  `entitas` varchar(50) NOT NULL,
  `entitas_id` bigint(20) unsigned DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_activity_entitas` (`entitas`,`entitas_id`),
  KEY `idx_activity_created` (`created_at`),
  KEY `fk_activity_user` (`user_id`),
  CONSTRAINT `fk_activity_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `administrasi_skor` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `guru_id` bigint(20) unsigned NOT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `butir_kode` varchar(4) NOT NULL,
  `skor` tinyint(4) DEFAULT NULL,
  `keterangan` varchar(200) DEFAULT NULL,
  `diisi_oleh` bigint(20) unsigned NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_skor` (`guru_id`,`tahun_ajaran`,`butir_kode`),
  KEY `idx_skor_tahun` (`tahun_ajaran`),
  KEY `fk_skor_user` (`diisi_oleh`),
  CONSTRAINT `fk_skor_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_skor_user` FOREIGN KEY (`diisi_oleh`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_skor` CHECK (`skor` is null or `skor` between 0 and 4)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `agenda_kelas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `jadwal_id` bigint(20) unsigned DEFAULT NULL,
  `guru_id` bigint(20) unsigned NOT NULL,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `pelajaran_id` bigint(20) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `materi_hari_ini` text DEFAULT NULL,
  `materi_selanjutnya` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_agenda_unik` (`guru_id`,`kelas_id`,`pelajaran_id`,`tanggal`,`jam_mulai`),
  KEY `idx_agenda_tanggal` (`tanggal`),
  KEY `idx_agenda_kelas_tanggal` (`kelas_id`,`tanggal`),
  KEY `idx_agenda_guru_tanggal` (`guru_id`,`tanggal`),
  KEY `idx_agenda_pelajaran` (`pelajaran_id`),
  KEY `fk_agenda_jadwal` (`jadwal_id`),
  CONSTRAINT `fk_agenda_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_agenda_jadwal` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_agenda_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_agenda_pelajaran` FOREIGN KEY (`pelajaran_id`) REFERENCES `pelajaran` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `auth_token` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `last_used_at` datetime DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_auth_token_hash` (`token_hash`),
  KEY `idx_auth_token_user` (`user_id`),
  KEY `idx_auth_token_expires` (`expires_at`),
  CONSTRAINT `fk_auth_token_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `guru` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_guru_user` (`user_id`),
  UNIQUE KEY `uq_guru_nip` (`nip`),
  KEY `idx_guru_nama` (`nama`),
  CONSTRAINT `fk_guru_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `guru_profil` (
  `guru_id` bigint(20) unsigned NOT NULL,
  `status_kepegawaian` enum('PNS','PPPK','Non PNS') DEFAULT NULL,
  `nip` varchar(25) DEFAULT NULL,
  `nuptk` varchar(25) DEFAULT NULL,
  `npk` varchar(25) DEFAULT NULL,
  `pangkat_golongan` varchar(60) DEFAULT NULL,
  `jenis_guru` varchar(60) DEFAULT NULL,
  `mapel_diampu` varchar(120) DEFAULT NULL,
  `pendidikan_terakhir` enum('SMA','D3','D4','S1','S2','S3') DEFAULT NULL,
  `sesuai_mapel` tinyint(1) DEFAULT NULL,
  `mulai_mengajar_tahun` smallint(6) DEFAULT NULL,
  `jumlah_pelatihan` smallint(6) DEFAULT NULL,
  `jtm_per_minggu` smallint(6) DEFAULT NULL,
  `tugas_tambahan` varchar(150) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`guru_id`),
  CONSTRAINT `fk_guru_profil_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `jadwal` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `guru_id` bigint(20) unsigned NOT NULL,
  `pelajaran_id` bigint(20) unsigned NOT NULL,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_jadwal_guru_hari` (`guru_id`,`hari`),
  KEY `idx_jadwal_kelas_hari` (`kelas_id`,`hari`),
  KEY `idx_jadwal_pelajaran` (`pelajaran_id`),
  CONSTRAINT `fk_jadwal_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_jadwal_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_jadwal_pelajaran` FOREIGN KEY (`pelajaran_id`) REFERENCES `pelajaran` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `kalender_pendidikan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `judul` varchar(150) NOT NULL,
  `keterangan` varchar(500) DEFAULT NULL,
  `jenis` enum('libur','ujian','kegiatan','rapat','lainnya') NOT NULL DEFAULT 'kegiatan',
  `sumber` enum('pusat','kanwil','madrasah') NOT NULL DEFAULT 'madrasah',
  `tahun_ajaran` varchar(9) DEFAULT NULL,
  `dibuat_oleh` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kalender` (`tanggal_mulai`,`judul`),
  KEY `idx_rentang` (`tanggal_mulai`,`tanggal_selesai`),
  KEY `idx_kalender_tahun` (`tahun_ajaran`),
  KEY `fk_kalender_user` (`dibuat_oleh`),
  CONSTRAINT `fk_kalender_user` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `kbc_checklist_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `indikator` enum('ramah_anak','lingkungan') NOT NULL,
  `kode` varchar(12) NOT NULL,
  `pernyataan` varchar(255) NOT NULL,
  `rujukan` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kbc_item_kode` (`kode`),
  KEY `idx_kbc_item_indikator` (`indikator`,`aktif`,`urutan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `kbc_checklist_nilai` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` int(10) unsigned NOT NULL,
  `bulan` char(7) NOT NULL,
  `skor` tinyint(3) unsigned NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `diisi_oleh` bigint(20) unsigned NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kbc_nilai_item_bulan` (`item_id`,`bulan`),
  KEY `idx_kbc_nilai_bulan` (`bulan`),
  KEY `fk_kbc_nilai_user` (`diisi_oleh`),
  CONSTRAINT `fk_kbc_nilai_item` FOREIGN KEY (`item_id`) REFERENCES `kbc_checklist_item` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_kbc_nilai_user` FOREIGN KEY (`diisi_oleh`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_kbc_skor` CHECK (`skor` between 0 and 4)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `kelas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tingkat` tinyint(3) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kelas_tingkat` (`tingkat`),
  CONSTRAINT `chk_kelas_tingkat` CHECK (`tingkat` in (7,8,9))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `login_attempt` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `berhasil` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_attempt_lookup` (`username`,`ip_address`,`created_at`),
  KEY `idx_login_attempt_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `nilai_harian` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `agenda_id` bigint(20) unsigned NOT NULL,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nilai_harian` (`agenda_id`,`siswa_id`),
  KEY `idx_nilai_siswa` (`siswa_id`),
  KEY `idx_nilai_harian_laporan` (`agenda_id`,`siswa_id`,`nilai`),
  CONSTRAINT `fk_nilai_agenda` FOREIGN KEY (`agenda_id`) REFERENCES `agenda_kelas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_nilai_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_nilai_range` CHECK (`nilai` >= 0 and `nilai` <= 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `pelajaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pelajaran_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `pembiasaan_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `pembiasaan_id` int(10) unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `periode_key` varchar(10) NOT NULL,
  `status` enum('diajukan','terverifikasi','ditolak') NOT NULL,
  `sumber` enum('guru','murid') NOT NULL,
  `diajukan_pada` datetime DEFAULT NULL,
  `diverifikasi_oleh` bigint(20) unsigned DEFAULT NULL,
  `diverifikasi_pada` datetime DEFAULT NULL,
  `poin_diberikan` tinyint(3) unsigned DEFAULT NULL,
  `catatan` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pembiasaan_log` (`siswa_id`,`pembiasaan_id`,`periode_key`),
  KEY `idx_pembiasaan_status` (`status`,`tanggal`),
  KEY `idx_pembiasaan_laporan` (`pembiasaan_id`,`tanggal`,`status`),
  KEY `idx_pembiasaan_siswa_tanggal` (`siswa_id`,`tanggal`),
  KEY `fk_pembiasaan_log_user` (`diverifikasi_oleh`),
  CONSTRAINT `fk_pembiasaan_log_master` FOREIGN KEY (`pembiasaan_id`) REFERENCES `pembiasaan_master` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pembiasaan_log_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pembiasaan_log_user` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `pembiasaan_master` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `kategori` enum('ibadah','adab','lingkungan','sosial') NOT NULL,
  `periode` enum('harian','mingguan') NOT NULL DEFAULT 'harian',
  `hari` tinyint(3) unsigned DEFAULT NULL,
  `mode_input` enum('guru','murid') NOT NULL DEFAULT 'guru',
  `poin` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `aktif_sejak` date NOT NULL,
  `aktif_sampai` date DEFAULT NULL,
  `urutan` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pembiasaan_kode` (`kode`),
  KEY `idx_pembiasaan_aktif` (`aktif_sejak`,`aktif_sampai`),
  CONSTRAINT `chk_pembiasaan_hari` CHECK (`hari` is null or `hari` between 1 and 7),
  CONSTRAINT `chk_pembiasaan_poin` CHECK (`poin` between 1 and 3)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `pengaturan` (
  `key` varchar(100) NOT NULL,
  `value` varchar(255) NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `point_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tahun_ajaran_id` bigint(20) unsigned NOT NULL,
  `target_type` enum('guru','siswa') NOT NULL,
  `target_id` bigint(20) unsigned NOT NULL,
  `agenda_id` bigint(20) unsigned DEFAULT NULL,
  `ref_point_id` bigint(20) unsigned DEFAULT NULL,
  `jenis` enum('guru_hadir','guru_peduli','siswa_hadir','siswa_bertanya','siswa_maju','siswa_tugas','siswa_tidak_menulis','siswa_tidur','siswa_main_hp','siswa_sulit_diatur','siswa_bolos','pembiasaan') NOT NULL,
  `nilai` int(11) NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `dibatalkan` tinyint(1) NOT NULL DEFAULT 0,
  `dibatalkan_by` bigint(20) unsigned DEFAULT NULL,
  `dibatalkan_at` datetime DEFAULT NULL,
  `alasan_batal` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_point_target` (`target_type`,`target_id`),
  KEY `idx_point_agenda` (`agenda_id`),
  KEY `idx_point_tahun` (`tahun_ajaran_id`),
  KEY `idx_point_created` (`created_at`),
  KEY `fk_point_created_by` (`created_by`),
  KEY `fk_point_dibatalkan_by` (`dibatalkan_by`),
  KEY `idx_point_ref` (`ref_point_id`),
  KEY `idx_point_dashboard` (`target_type`,`target_id`,`tahun_ajaran_id`,`dibatalkan`),
  CONSTRAINT `fk_point_agenda` FOREIGN KEY (`agenda_id`) REFERENCES `agenda_kelas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_point_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_point_dibatalkan_by` FOREIGN KEY (`dibatalkan_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_point_ref` FOREIGN KEY (`ref_point_id`) REFERENCES `point_log` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_point_tahun` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `qr_token` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `token` char(64) NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_qr_token_tanggal` (`tanggal`),
  UNIQUE KEY `uq_qr_token_token` (`token`),
  KEY `fk_qr_token_created_by` (`created_by`),
  CONSTRAINT `fk_qr_token_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `ranking_harian` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `total_point` int(11) NOT NULL DEFAULT 0,
  `peringkat` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ranking_tanggal_siswa` (`tanggal`,`siswa_id`),
  KEY `idx_ranking_tanggal_peringkat` (`tanggal`,`peringkat`),
  KEY `fk_ranking_siswa` (`siswa_id`),
  CONSTRAINT `fk_ranking_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `siswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nis` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_siswa_user` (`user_id`),
  UNIQUE KEY `uq_siswa_nis` (`nis`),
  KEY `idx_siswa_kelas_aktif` (`kelas_id`,`aktif`),
  KEY `idx_siswa_nama` (`nama`),
  CONSTRAINT `fk_siswa_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_siswa_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `tahun_ajaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(30) NOT NULL,
  `semester` enum('ganjil','genap') NOT NULL DEFAULT 'ganjil',
  `aktif` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tahun_ajaran` (`nama`,`semester`),
  KEY `idx_tahun_ajaran_aktif` (`aktif`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','guru','wali','murid') NOT NULL,
  `is_super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `wali` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wali_user` (`user_id`),
  KEY `idx_wali_nama` (`nama`),
  CONSTRAINT `fk_wali_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `wali_siswa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `wali_user_id` bigint(20) unsigned NOT NULL,
  `siswa_id` bigint(20) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wali_siswa` (`wali_user_id`,`siswa_id`),
  KEY `idx_wali_siswa_siswa` (`siswa_id`),
  CONSTRAINT `fk_wali_siswa_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_wali_siswa_wali` FOREIGN KEY (`wali_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

SET FOREIGN_KEY_CHECKS = 1;
