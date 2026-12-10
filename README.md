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

## Instalasi & Menjalankan

### 1. Siapkan database

Buat database `rpl-siakad` melalui phpMyAdmin atau MySQL:

```sql
CREATE DATABASE `rpl-siakad` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Konfigurasi koneksi ada di `common/config/main-local.php` (default XAMPP: host `localhost`, user `root`, password kosong). File konfigurasi lokal sudah disertakan di repo agar bisa langsung dipakai; sesuaikan jika MySQL di komputer lain memakai password/port berbeda.

### 2. Install dependensi & migrasi

```bash
composer install

# Tabel RBAC harus dibuat lebih dulu
php yii migrate --migrationPath=@yii/rbac/migrations

# Skema SIAKAD + seed data demo
php yii migrate
```

### 3. Akses aplikasi

```bash
# Backend  : http://localhost/rpl-siakad/backend/web/
# Frontend : http://localhost/rpl-siakad/frontend/web/
```

## Akun Demo (seed)
| Role | Username | Password |
|---|---|---|
| Admin Akademik | `admin` | `admin123` |
| Kaprodi | `kaprodi` | `kaprodi123` |
| Dosen | `dosen1` / `dosen2` | `dosen123` |
| Mahasiswa | `mhs1` ... `mhs4` | `mhs123` |

## Dokumentasi Proyek
- Diagram UML (Use Case, Activity, Sequence, Class, Component, Deployment) — lihat `docs/uml/`
- Dokumen SRS — lihat `docs/SRS.md`
- Laporan akhir RPL — lihat `docs/laporan.md`
