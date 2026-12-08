# alasyari-system

Sistem informasi madrasah MTs Al-Asy'ari: kehadiran guru dan siswa, agenda kelas, poin, peringkat,
serta portal wali dan murid.
Dibangun dengan **CodeIgniter 4.7.5**.

- Role: `admin`, `guru`, `wali`, `murid`.
- Data awal: salinan data madrasah yang sudah berjalan.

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
lalu impor `database/schema.sql` saja (data uji dikelola oleh suite test).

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

`database/objects.sql` berisi objek database tersimpan (tahap pengembangan lanjutan). `database/grants.sql`
dijalankan oleh admin DB (membuat user aplikasi + GRANT/REVOKE):

```bash
mysql -u root < database/grants.sql
```

> File SQL di `database/` dibuat bertahap sesuai fitur.

### 3. Jalankan

```bash
php spark serve
```

Buka http://localhost:8080. Data awal mencakup 76 akun, 56 siswa, 14 guru, 3 kelas, dan
12 mata pelajaran. Kredensial akun awal tidak dicantumkan di repositori; hubungi administrator
sekolah untuk mendapatkannya.

## Build

CSS Tailwind ter-build sudah tersedia di `public/assets/app.css` (di-commit), sehingga aplikasi
langsung bisa dijalankan tanpa Node. Rebuild hanya diperlukan bila mengubah `resources/tailwind.css`,
`tailwind.config.js`, atau menambah class Tailwind baru di view:

```bash
npm install          # sekali saja (menyiapkan toolchain CSS)
npm run css:build    # minify menghasilkan public/assets/app.css
npm run css:watch    # opsional: build otomatis tiap ada perubahan saat development
```

### Jalankan server development

```bash
php spark serve
```

Server berjalan di http://localhost:8080 (atau sesuai `app.baseURL` di `.env`).
Ubah kode di `app/` (Controller, Model, View) tanpa perlu restart; muat ulang peramban saja.
Node/`css:watch` hanya dibutuhkan bila ikut mengubah styling.

### Menjalankan pengujian

```bash
vendor/bin/phpunit           # seluruh suite test (memakai DB test dari database.tests.*)
php spark routes             # daftar route aplikasi (berguna saat debugging)
```

Test suite memakai database terpisah `alasyari_system_test` (lihat sub-bagian 1) sehingga data
asli tidak terganggu.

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

## Penggunaan Aplikasi

Aplikasi diakses lewat peramban. Login dilakukan sekali dengan **Username** dan **Password** yang
diberikan oleh administrator madrasah. Setelah masuk, menu yang tersedia disesuaikan dengan
peran (role) Anda.

Setiap peran memiliki ruang kerja sendiri:

| Peran | Deskripsi |
| --- | --- |
| Administrator | Mengelola seluruh data madrasah (pengguna, guru, siswa, wali, kelas, pelajaran, jadwal, tahun ajaran, pengaturan) serta memantau kehadiran guru. |
| Guru | Mencatat kehadiran harian, mengisi agenda kelas, absensi siswa, poin, dan nilai harian. |
| Wali Murid | Memantau data anak (kelas, NIS, dan poin tahun berjalan). |
| Murid | Melihat data diri (kelas, NIS, dan poin tahun berjalan). |

### Administrator

Semua menu berikut muncul di bilah sisi (sidebar) setelah login sebagai administrator:

- **QR Absensi** — menampilkan kode QR kehadiran guru untuk hari berjalan. Guru memindai kode ini
  (atau mengetik kode cadangan yang tampil di bawah QR) untuk dicatat hadir. Status kehadiran,
  dan jumlah guru hadir/belum, tampil otomatis di sini.
- **Riwayat absensi** — melihat rekap kehadiran guru per hari.
- **Agenda kelas** — melihat seluruh agenda (pertemuan) kelas, termasuk materi dan rekap kehadiran
  siswa. Bisa difilter berdasarkan tanggal, kelas, dan guru. Klik **Buka** untuk detail satu agenda.
- **Nilai harian** — melihat rekap nilai harian seluruh kelas.
- **Pengguna** — membuat akun baru, mengedit, mereset kata sandi, serta mengaktifkan/menonaktifkan
  akun pengguna.
- **Guru** — menambah/mengubah data guru, dan mengatur status aktifnya.
- **Siswa** — menambah/mengubah data siswa, dan mengatur status aktifnya.
- **Wali** — menambah data wali murid, melihat detail, serta menghubungkan/memutus hubungan wali
  dengan anaknya. (Bagian detail wali dapat memuat daftar anak tertaut darinya.)
- **Kelas** — melihat daftar kelas madrasah.
- **Pelajaran** — menambah/mengubah daftar mata pelajaran.
- **Jadwal** — menambah, mengubah, dan menghapus jadwal pelajaran.
- **Tahun ajaran** — mengelola daftar tahun ajaran, mengaktifkan yang berjalan, dan melakukan
  proses kenaikan kelas.
- **Pengaturan** — mengubah pengaturan umum aplikasi.

Cara umum mengisi/mengubah data: gunakan tombol **+ Baru / Tambah**, isi formulir, lalu simpan.
Tombol **Ubah / Edit** untuk memperbaiki data yang ada. Perubahan yang tersimpan langsung berlaku.

### Guru

Bergantung pada akun, menu yang tersedia untuk guru:

- **Agenda kelas** — membuat agenda (pertemuan) baru dengan tombol **+ Agenda baru**, lalu membuka
  agenda tersebut untuk mencatat materi, absensi siswa, poin, dan nilai. Kode kehadiran siswa
  direkap di kolom **Kehadiran** (H = hadir, B = bolos, A = alpa).
- **Nilai harian** — mengisi nilai harian siswa lewat agenda, dan melihat rekap.
- **Scan absensi** — mencatat kehadiran diri sendiri setiap hari. Arahkan kamera ke kode QR yang
  ditampilkan administrator, atau ketik kode cadangan secara manual. Absensi hanya dapat dilakukan
  sekali per hari.
- **Riwayat absensi** — melihat riwayat kehadiran guru Anda sendiri.

### Wali Murid

Setelah login, tampil halaman **Dashboard** berisi kartu **Anak saya**. Setiap kartu menampilkan
nama anak, kelas, nomor induk (NIS), dan poin tahun berjalan. Jika belum ada anak yang tertaut ke
akun, muncul keterangan "Belum ada data anak yang tertaut".

### Murid

Setelah login, tampil halaman **Dashboard** berisi kartu **Data saya** dengan nama, kelas, nomor
induk (NIS), dan poin tahun berjalan. Jika data murid belum tersedia, muncul keterangan yang
sesuai.

> Catatan: portal detail (mis. riwayat nilai/absensi per siswa untuk wali dan murid) sedang
> dikembangkan secara bertahap. Saat ini wali dan murid dapat melihat ringkasan data di Dashboard.

## Konvensi

- Objek SQL lanjutan (procedure/function/trigger/VIEW) disiapkan pada tahap pengembangan lanjutan.
- Validasi memakai aturan CI4; pesan Bahasa Indonesia.
- Perubahan skema selalu lewat file SQL di `database/`, bukan edit manual di phpMyAdmin.

## Dokumentasi

- User guide CodeIgniter: https://www.codeigniter.com/user_guide/index.html