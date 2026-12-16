# SISTEM AKADEMIK (SIAKAD) — Kelompok 3 (RPL)

Aplikasi web **Sistem Informasi Akademik (SIAKAD)** untuk membantu pengelolaan data akademik: mahasiswa, dosen, mata kuliah, jadwal perkuliahan, pengisian KRS, presensi, input & rekap nilai, serta laporan akademik secara terstruktur.

Sistem dibangun dengan framework **Yii2 (Advanced Project Template)** arsitektur **MVC**, memakai **RBAC** untuk pemisahan hak akses 4 aktor: **Admin Akademik**, **Kaprodi**, **Dosen**, dan **Mahasiswa**.

## Tech Stack
- **Framework:** Yii2 (Advanced Template) — PHP 8.2
- **Frontend:** HTML5, CSS3 (Bootstrap 4 via **AdminLTE 3**), JavaScript
- **Database:** MySQL Server (XAMPP)
- **Autentikasi & Otorisasi:** Yii2 RBAC (DbManager)
- **Tools & Kolaborasi:** Git & GitHub, Figma (UI/UX), PlantUML (UML)

## Anggota Kelompok 3 & Pembagian Tugas
1. **Hanif Fauzan** ([@NiveFauzan](https://github.com/NiveFauzan)) — Project Manager, System Analyst & Database Engineer (perancangan kebutuhan, UML, skema database MySQL, koordinasi tim)
2. **Hang Fathih Aghna** ([@fathihaghna](https://github.com/fathihaghna)) — Backend & Logic Developer (arsitektur MVC, autentikasi multi-role, controller KRS/jadwal/nilai, RBAC)
3. **Putra Tegar** ([@putrategar123](https://github.com/putrategar123)) — UI/UX Designer & Frontend Developer (desain Figma, layout AdminLTE, tampilan halaman Mahasiswa, Dosen, Admin)
4. **Muhammad Luthfi Syardi** ([@mluthfisyardi](https://github.com/mluthfisyardi)) — Quality Assurance, Integration & Technical Writer (pengujian, integrasi modul, dokumentasi & laporan RPL)

## Aktor & Hak Akses
| Aktor | Hak Akses |
|---|---|
| Admin Akademik | Semua hak: kelola pengguna, master data, jadwal, verifikasi KRS, laporan |
| Kaprodi | Kelola master data, jadwal, verifikasi KRS, laporan |
| Dosen | Jadwal mengajar, input presensi, input nilai |
| Mahasiswa | Pengisian KRS, lihat jadwal, lihat nilai, lihat presensi |

## Fitur Utama
1. **Manajemen Akun & Hak Akses** — login multi-role (RBAC) dan pengelolaan pengguna.
2. **Manajemen Master Akademik** — prodi, mahasiswa, dosen, mata kuliah, tahun ajaran.
3. **Jadwal Perkuliahan** — pengaturan jadwal per mata kuliah/kelas.
4. **KRS** — pengisian KRS mahasiswa dan verifikasi oleh admin/kaprodi.
5. **Presensi & Nilai** — input presensi & nilai oleh dosen, lihat riwayat oleh mahasiswa.
6. **Laporan** — rekap nilai, presensi, dan data akademik.

### Pengajuan Akun
Mahasiswa atau dosen yang sudah terdaftar di data master tetapi belum memiliki akun dapat mengajukan akun melalui tautan **Ajukan akun** di halaman login frontend (`/site/ajukan-akun`). Pengajuan diverifikasi oleh **Admin Akademik** pada menu **Pengajuan akun** (`/pengajuan-akun/index`); jumlah pengajuan yang menunggu juga tampil pada kartu dashboard admin. Role pengguna ditetapkan otomatis oleh sistem sesuai jenis pemohon (mahasiswa/dosen), sehingga pemohon tidak dapat memilih role sendiri. Tidak ada pendaftaran mandiri di luar alur ini.

## Struktur Direktori (Yii2 Advanced)
```text
rpl-siakad/
├── backend/                 # Panel Admin Akademik & Kaprodi
│   ├── controllers/         # Prodi, Mahasiswa, Dosen, MataKuliah, Jadwal, Krs, Laporan, User, dll.
│   └── views/               # Tampilan AdminLTE (layout + CRUD + laporan)
├── frontend/                # Portal Mahasiswa & Dosen
│   ├── controllers/         # MahasiswaController, DosenController
│   └── views/               # KRS, jadwal, nilai, presensi
├── common/
│   ├── models/              # AR models (User, Mahasiswa, Dosen, Krs, Nilai, dll.)
│   └── config/              # Konfigurasi bersama (db, authManager/RBAC)
├── console/
│   └── migrations/          # Migrasi database (skema + RBAC + seed)
├── vendor/
└── README.md
```

## Instalasi & Menjalankan (untuk orang lain)

Panduan ini untuk pertama kali mengambil project dari GitHub dan menjalankannya di komputer lain (Windows + XAMPP).

### 0. Prasyarat

Pastikan sudah terpasang:

- **Git** — cek dengan `git --version`
- **XAMPP** dengan PHP 8.2+ dan MySQL — cek dengan `php -v`
- **Composer** — cek dengan `composer -V`

Jika `php` atau `composer` tidak dikenali, gunakan path langsung:

```bat
C:\xampp\php\php.exe -v
C:\xampp\php\php.exe C:\ProgramData\ComposerSetup\bin\composer.phar -V
```

### 1. Ambil project dari GitHub

Buka terminal, lalu masuk ke folder `htdocs` XAMPP:

```bat
cd C:\xampp\htdocs
git clone https://github.com/NiveFauzan/rpl-siakad.git
cd rpl-siakad
```

Jika project **sudah pernah di-clone** dan hanya ingin mengambil update terbaru:

```bat
cd C:\xampp\htdocs\rpl-siakad
git pull origin main
```

> Pastikan folder project bernama `rpl-siakad`. Jika nama folder berbeda, sesuaikan URL di langkah 5.

### 2. Jalankan Apache dan MySQL

Buka **XAMPP Control Panel**, lalu klik **Start** pada:

- Apache
- MySQL

Pastikan tidak ada error port. Apache harus berjalan agar aplikasi bisa dibuka lewat browser.

### 3. Buat database

Buka **http://localhost/phpmyadmin**, lalu:

1. Klik **New / Baru** di sidebar kiri.
2. Isi nama database: `rpl-siakad`.
3. Pilih collation: `utf8mb4_unicode_ci`.
4. Klik **Create / Buat**.

Alternatif lewat terminal:

```bat
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE `rpl-siakad` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 4. Cek konfigurasi database

Buka file:

```text
common/config/main-local.php
```

Bagian pentingnya:

```php
'db' => [
    'class' => \yii\db\Connection::class,
    'dsn' => 'mysql:host=localhost;dbname=rpl-siakad',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
],
```

Default XAMPP: user `root`, password kosong. Jika MySQL di komputermu memakai password atau port lain, ubah bagian tersebut, misalnya:

```php
'dsn' => 'mysql:host=127.0.0.1;port=3307;dbname=rpl-siakad',
'username' => 'root',
'password' => 'passwordmu',
```

### 5. Install dependensi

Dari root project (`C:\xampp\htdocs\rpl-siakad`):

```bat
composer install
```

Jika Composer tidak dikenali:

```bat
C:\xampp\php\php.exe C:\ProgramData\ComposerSetup\bin\composer.phar install
```

Tunggu sampai folder `vendor` selesai dibuat. Tanpa `vendor`, file `yii` tidak bisa dijalankan.

### 6. Jalankan migrasi database

Urutannya penting. Pertama buat tabel RBAC:

```bat
php yii migrate --migrationPath=@yii/rbac/migrations
```

Lalu buat tabel SIAKAD dan isi data demo:

```bat
php yii migrate
```

Saat muncul pertanyaan:

```text
Apply all? (yes|no)
```

ketik `yes` lalu Enter.

Jika `php` tidak dikenali:

```bat
C:\xampp\php\php.exe yii migrate --migrationPath=@yii/rbac/migrations
C:\xampp\php\php.exe yii migrate
```

Ringkasan file migrasi:

| Perintah | Fungsi |
|---|---|
| `migrate --migrationPath=@yii/rbac/migrations` | Membuat tabel `auth_*` untuk RBAC |
| `migrate` | Membuat tabel akademik + RBAC SIAKAD + data demo |

### 7. Buka aplikasi

Pastikan Apache dan MySQL masih berjalan.

| Area | URL |
|---|---|
| Panel Admin / Kaprodi | http://localhost/rpl-siakad/backend/web/ |
| Portal Mahasiswa / Dosen | http://localhost/rpl-siakad/frontend/web/ |

Jika folder project bukan `rpl-siakad`, ganti bagian `rpl-siakad` pada URL sesuai nama foldermu.

### 8. Login

Gunakan akun demo berikut:

| Role | Username | Password |
|---|---|---|
| Admin Akademik | `admin` | `admin123` |
| Kaprodi | `kaprodi` | `kaprodi123` |
| Dosen | `dosen1` / `dosen2` | `dosen123` |
| Mahasiswa | `mhs1` ... `mhs4` | `mhs123` |

Admin dan Kaprodi masuk lewat **backend**. Dosen dan Mahasiswa masuk lewat **frontend**.

### 9. Update project setelah ada perubahan

Jika sudah pernah clone dan ingin mengambil update dari GitHub:

```bat
cd C:\xampp\htdocs\rpl-siakad
git pull origin main
composer install
php yii migrate
```

`composer install` dan `php yii migrate` hanya perlu dijalankan ulang jika ada perubahan dependensi atau migrasi. Jika tidak ada perubahan, cukup `git pull`.

### 10. Troubleshooting

| Masalah | Penyebab & solusi |
|---|---|
| `could not open input file: yii` | Terminal belum berada di root project, atau file `yii` belum ada. Jalankan `cd C:\xampp\htdocs\rpl-siakad`, lalu `dir yii`. Jika belum ada, `git pull origin main`. |
| `Class "yii\bootstrap4\ActiveForm" not found` | Dependensi Bootstrap 4 belum terpasang. Jalankan `composer install` di root project, lalu restart Apache. Jika masih muncul: `composer require yiisoft/yii2-bootstrap4:~2.0.8`. |
| `Unknown database 'rpl-siakad'` | Database belum dibuat. Ulangi langkah 3. |
| `Connection refused` / `2002` | MySQL belum berjalan, atau host/port di `main-local.php` salah. |
| `Class not found` / `vendor/autoload.php` | Dependensi belum terpasang. Jalankan `composer install`. |
| Halaman 404 | Apache belum berjalan, atau URL/folder project salah. |
| Tampilan CSS tidak berubah | Hard refresh browser: `Ctrl + Shift + R`. |
| Login berhasil tapi 403 | Akun tidak sesuai portal. Admin/Kaprodi lewat backend; Dosen/Mahasiswa lewat frontend. |

## Dokumentasi Proyek
- Diagram UML (Use Case, Activity, Sequence, Class, Component, Deployment) — lihat `docs/uml/`
- Dokumen SRS — lihat `docs/SRS.md`
- Laporan akhir RPL — lihat `docs/laporan.md`
