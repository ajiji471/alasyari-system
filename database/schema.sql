-- alasyari_system: skema (fitur 1 auth, fitur 2 master, fitur 3 nilai, fitur 4 absensi)
-- Impor: mysql -u root alasyari_system < database/schema.sql
-- Idempoten: CREATE TABLE IF NOT EXISTS.

CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nama          VARCHAR(100) NOT NULL,
    role          ENUM('admin','guru') NOT NULL DEFAULT 'guru',
    created_at    DATETIME NULL,
    updated_at    DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kelas (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama       VARCHAR(20)  NOT NULL,
    tingkat    TINYINT UNSIGNED NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kelas_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mapel (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode       VARCHAR(10)  NOT NULL,
    nama       VARCHAR(100) NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_mapel_kode (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS siswa (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nis           VARCHAR(20)  NOT NULL,
    nama          VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L','P') NOT NULL,
    kelas_id      INT UNSIGNED NOT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat        VARCHAR(255) NULL,
    created_at    DATETIME NULL,
    updated_at    DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_siswa_nis (nis),
    KEY idx_siswa_nama (nama),
    CONSTRAINT fk_siswa_kelas FOREIGN KEY (kelas_id) REFERENCES kelas (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS nilai (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    siswa_id   INT UNSIGNED NOT NULL,
    mapel_id   INT UNSIGNED NOT NULL,
    nilai      DECIMAL(5,2) NOT NULL,
    tanggal    DATE NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_nilai_siswa (siswa_id),
    KEY idx_nilai_tanggal (tanggal),
    CONSTRAINT fk_nilai_siswa FOREIGN KEY (siswa_id) REFERENCES siswa (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_nilai_mapel FOREIGN KEY (mapel_id) REFERENCES mapel (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS nilai_audit (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nilai_id   INT UNSIGNED NOT NULL,
    aksi       ENUM('INSERT','UPDATE','DELETE') NOT NULL,
    nilai_lama DECIMAL(5,2) NULL,
    nilai_baru DECIMAL(5,2) NULL,
    waktu      DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_audit_nilai (nilai_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS absensi (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    siswa_id   INT UNSIGNED NOT NULL,
    tanggal    DATE NOT NULL,
    status     ENUM('H','S','I','A') NOT NULL,
    keterangan VARCHAR(255) NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_absensi_siswa_tanggal (siswa_id, tanggal),
    KEY idx_absensi_tanggal (tanggal),
    CONSTRAINT fk_absensi_siswa FOREIGN KEY (siswa_id) REFERENCES siswa (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;