# alasyari-system

Sistem informasi madrasah (siswa, kelas, mata pelajaran, nilai, absensi) untuk tugas Bahasa Query.
Dibangun dengan **CodeIgniter 4.7.5**.

- Aktor: `admin`, `guru` (minimal 2).
- Fitur: CRUD + validasi, query lanjutan (IN/BETWEEN/LIKE/NOT LIKE/AND-OR/SUM/COUNT/AVG/JOIN/VIEW),
  stored procedure, function, trigger, index, GRANT/REVOKE.
- Konsep asli: `.doc/concept/concept.md` (harness, tidak di-commit).

## Prasyarat

| Kebutuhan | Versi |
| --- | --- |
| PHP | >= 8.2 (diuji 8.4), ekstensi `intl`, `mbstring`, `mysqli`/`mysqlnd`, `json` |
| Composer | 2.x |
| MySQL / MariaDB | MySQL 8 / MariaDB 10.6+ (diuji MariaDB 11.8) |
| Node | tidak diperlukan |

## Instalasi

```bash
git clone <repo> alasyari-system
cd alasyari-system
composer install
```

## Pengaturan konfigurasi

### 1. Environment

Salin template lalu sesuaikan:

```bash
cp env .env
```

Isi penting di `.env`:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = 127.0.0.1
database.default.database = alasyari_system
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Produksi: `CI_ENVIRONMENT = production`, `app.baseURL` sesuai domain, dan kredensial DB khusus
(user `alasyari_app`, lihat `database/grants.sql`). `.env` tidak di-commit.

### 2. Database

Buat database lalu impor berurutan:

```bash
mysql -u root -e "CREATE DATABASE alasyari_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root alasyari_system < database/schema.sql
mysql -u root alasyari_system < database/seed.sql
mysql -u root alasyari_system < database/objects.sql
```

`database/grants.sql` dijalankan oleh admin DB (membuat user aplikasi + GRANT/REVOKE):

```bash
mysql -u root < database/grants.sql
```

> File SQL di `database/` dibuat bertahap sesuai fitur; lihat `.doc/plan/plan-main.md`.

### 3. Jalankan

```bash
php spark serve
```

Buka http://localhost:8080. Akun awal ada di `database/seed.sql`.

### 4. Uji

```bash
php spark routes          # daftar route
vendor/bin/phpunit        # test suite
```

## Struktur penting

```text
app/Config/Routes.php     definisi route
app/Config/Database.php   koneksi (nilai dari .env)
app/Controllers/          endpoint per domain
app/Models/               query + pemanggilan procedure
app/Views/                tampilan
database/                 schema, seed, objek SQL, grants
public/                   front controller
```

## Konvensi

- Objek SQL: `sp_*` (procedure), `fn_*` (function), `trg_*` (trigger), `v_*` (view), `idx_*` (index).
- Validasi memakai aturan CI4; pesan Bahasa Indonesia.
- Perubahan skema selalu lewat file SQL di `database/`, bukan edit manual di phpMyAdmin.

## Dokumentasi

- User guide CodeIgniter: https://www.codeigniter.com/user_guide/index.html
- Harness internal (tidak di-commit): `skill.md`, `agent.md`, `.doc/`.