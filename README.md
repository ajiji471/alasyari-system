# alasyari-system

Sistem informasi madrasah MTs Al-Asy'ari: kehadiran guru dan siswa, agenda kelas, poin, peringkat,
serta portal wali dan murid.
Dibangun dengan **CodeIgniter 4.7.5**.

- Role: `admin`, `guru`, `wali`, `murid`.
- Data awal: salinan data aplikasi KBC (`yazri_app`).
- Rencana paritas penuh: `.doc/plan/plan-07-kbc-parity.md`.

## Prasyarat

| Kebutuhan | Versi |
| --- | --- |
| PHP | >= 8.2 (diuji 8.4), ekstensi `intl`, `mbstring`, `mysqli`/`mysqlnd`, `json` |
| Composer | 2.x |
| MySQL / MariaDB | MySQL 8 / MariaDB 10.6+ (diuji MariaDB 11.8) |
| Node | 18+ (hanya untuk rebuild CSS Tailwind) |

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

database.tests.hostname = 127.0.0.1
database.tests.database = alasyari_system_test
database.tests.username = root
database.tests.password =
database.tests.DBDriver = MySQLi
database.tests.port = 3306
```

`database.tests.*` dipakai otomatis saat `ENVIRONMENT=testing` (phpunit). Buat DB test terpisah:
`mysql -u root -e "CREATE DATABASE alasyari_system_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"`
lalu impor `database/schema.sql` saja (fixture test mengisi datanya sendiri).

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

`database/objects.sql` sengaja kosong sampai fase P12 (objek SQL skema KBC). `database/grants.sql`
dijalankan oleh admin DB (membuat user aplikasi + GRANT/REVOKE):

```bash
mysql -u root < database/grants.sql
```

> File SQL di `database/` dibuat bertahap sesuai fitur; lihat `.doc/plan/plan-main.md`.

### 3. Jalankan

```bash
php spark serve
```

Buka http://localhost:8080. Data awal berasal dari aplikasi KBC (76 akun, 56 siswa, 14 guru,
3 kelas, 12 mata pelajaran). Akun contoh: `admin` / `admin123`, `udi.samhudi` / `123` (guru),
`T02002` / `123` (murid). Password akun lama mengikuti data KBC.

### 4. CSS (Tailwind)

CSS ter-build sudah tersedia di `public/assets/app.css` (di-commit). Rebuild hanya bila mengubah
`resources/tailwind.css`, `tailwind.config.js`, atau class Tailwind di view:

```bash
npm install          # sekali saja
npm run css:build    # minify ke public/assets/app.css
npm run css:watch    # opsional saat development
```

### 5. Uji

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

- Objek SQL lanjutan (procedure/function/trigger/VIEW) disiapkan pada fase akhir paritas.
- Validasi memakai aturan CI4; pesan Bahasa Indonesia.
- Perubahan skema selalu lewat file SQL di `database/`, bukan edit manual di phpMyAdmin.

## Dokumentasi

- Status paritas: `.doc/plan/plan-main.md` (P0–P4 selesai, lanjut P5), detail per fase di `.doc/plan/plan-07-kbc-parity.md`.
- User guide CodeIgniter: https://www.codeigniter.com/user_guide/index.html
- Harness internal (tidak di-commit): `skill.md`, `agent.md`, `.doc/`.