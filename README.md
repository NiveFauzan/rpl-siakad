# SIAKAD — Sistem Informasi Akademik

SIAKAD adalah aplikasi web Sistem Informasi Akademik untuk Kelompok 3 RPL. Repository ini menyediakan portal akademik untuk Mahasiswa dan Dosen serta panel administrasi untuk Admin Akademik dan Kaprodi.

## Akses Aplikasi

| Area | Aktor | URL |
|---|---|---|
| Portal Akademik | Mahasiswa dan Dosen | https://rpl-siakad-production.up.railway.app/ |
| Panel Administrasi | Admin Akademik dan Kaprodi | https://rpl-siakad-production.up.railway.app/backend |

### Akun Demo

| Aktor | Username | Password |
|---|---|---|
| Admin Akademik | `admin` | `admin123` |
| Kaprodi | `kaprodi` | `kaprodi123` |
| Dosen | `dosen1` atau `dosen2` | `dosen123` |
| Mahasiswa | `mhs1` hingga `mhs4` | `mhs123` |

## Tentang Repository

Repository ini dibangun menggunakan Yii2 Advanced Project Template dan menerapkan pemisahan hak akses berbasis RBAC. Aplikasi terhubung ke database MySQL dan sudah dikemas untuk deployment menggunakan Docker serta Railway.

Stack utama:

- PHP 8.3
- Yii2 Advanced Project Template
- Apache
- MySQL
- Bootstrap 4 dan AdminLTE 3
- Lucide Icons
- Yii RBAC
- Docker
- Railway

## Aktor dan Hak Akses

| Aktor | Hak akses utama |
|---|---|
| Admin Akademik | Pengelolaan pengguna, master data, jadwal, pengajuan akun, verifikasi KRS, dan laporan |
| Kaprodi | Pengelolaan master data, jadwal, verifikasi KRS, dan laporan |
| Dosen | Jadwal mengajar, input presensi, dan input nilai |
| Mahasiswa | Pengisian KRS, jadwal kuliah, nilai, dan presensi |

## Fitur Utama

- Autentikasi dan otorisasi multi-role
- Pengelolaan akun Admin, Kaprodi, Dosen, dan Mahasiswa
- Pengajuan akun mahasiswa/dosen dengan verifikasi Admin Akademik
- Lupa password dan ganti password untuk seluruh actor
- Pengelolaan prodi, mahasiswa, dosen, mata kuliah, dan tahun ajaran
- Pengelolaan jadwal kuliah
- Pengisian KRS oleh mahasiswa
- Verifikasi KRS oleh Admin/Kaprodi
- Input dan rekap presensi
- Input dan rekap nilai
- Rekap laporan akademik
- Dashboard khusus berdasarkan role
- Identitas visual SIAKAD dengan logo akademik berbasis SVG

## Pengajuan Akun

Mahasiswa atau dosen yang belum memiliki akun dapat mengajukan akun dari portal frontend. Pemohon memasukkan jenis identitas, NIM atau NIDN, username (dipakai untuk login), email, dan password.

Alur pengajuan:

1. Pemohon mengirim pengajuan dengan status `pending`.
2. Sistem mengecek data mahasiswa/dosen pada master data.
3. Pemohon tidak dapat memilih role secara langsung.
4. Admin Akademik menyetujui atau menolak pengajuan.
5. Jika disetujui, sistem membuat akun aktif, memberikan role sesuai identitas, dan menautkan `user_id` ke profil akademik.

Role selalu ditentukan oleh tipe identitas, bukan oleh input pengguna.

## Pemulihan dan Keamanan Akun

Fitur pemulihan akun mencakup:

- Permintaan lupa password dengan email atau username
- Tautan reset password dengan masa berlaku
- Penolakan token kedaluwarsa atau tidak valid
- Pembuatan password baru dengan konfirmasi
- Ganti password untuk akun yang sudah login
- Validasi password lama
- Larangan menggunakan password lama sebagai password baru

## Struktur Repository

```text
rpl-siakad/
├── backend/
│   ├── controllers/          # Controller panel Admin dan Kaprodi
│   ├── views/                # Tampilan AdminLTE backend
│   └── web/                  # Entry point backend
├── frontend/
│   ├── controllers/          # Controller portal Mahasiswa dan Dosen
│   ├── models/               # Form pengajuan dan pemulihan password
│   ├── views/                # Tampilan portal akademik
│   └── web/                  # Entry point frontend
├── common/
│   ├── components/           # Komponen bersama, termasuk BrandLogo
│   ├── config/               # Konfigurasi database dan komponen Yii
│   ├── mail/                 # Template email
│   ├── models/               # User, Mahasiswa, Dosen, KRS, Nilai, dan model lain
│   └── views/                # Tampilan bersama
├── console/
│   └── migrations/           # Schema, RBAC, permission, dan seed data
├── docker/
│   ├── apache.conf           # Virtual host Apache
│   ├── entrypoint.sh         # Persiapan runtime dan migrasi
│   └── php.ini               # Konfigurasi PHP produksi
├── Dockerfile                # Image produksi aplikasi
├── docker-compose.prod.yml   # Pengujian stack Docker lokal
├── render.yaml               # Blueprint deployment Render
└── README.md
```

## Modul Utama

| Modul | Deskripsi |
|---|---|
| Pengguna | Autentikasi, role RBAC, lupa password, dan ganti password |
| Mahasiswa | Data identitas akademik, semester, prodi, dan akun |
| Dosen | Profil dosen, NIDN, jadwal mengajar, presensi, dan nilai |
| Mata Kuliah | Master mata kuliah dan bobot SKS |
| Jadwal | Jadwal perkuliahan untuk mahasiswa dan dosen |
| KRS | Pengisian dan verifikasi rencana studi |
| Presensi | Rekam kehadiran mahasiswa |
| Nilai | Input nilai dan perhitungan hasil akademik |
| Laporan | Rekap nilai, presensi, dan data akademik |
| Pengajuan Akun | Klaim akun dosen/mahasiswa untuk verifikasi Admin |

## Deployment

Aplikasi dipublikasikan menggunakan Docker pada Railway.

URL publik:

- Mahasiswa/Dosen: https://rpl-siakad-production.up.railway.app/
- Admin/Kaprodi: https://rpl-siakad-production.up.railway.app/backend

Deploy image dilayani oleh Apache dan Yii2 menggunakan `Dockerfile`. Pada startup, aplikasi dapat menjalankan migrasi database berdasarkan environment `RUN_MIGRATIONS`. Koneksi database dipasang melalui environment variables sehingga credential tidak disimpan dalam repository.

## Dokumentasi

- `docs/SRS.md` — spesifikasi kebutuhan perangkat lunak
- `docs/testing.md` — laporan dan kasus pengujian
- `docs/laporan.md` — ringkasan laporan proyek
- `docs/uml/` — diagram Use Case, Activity, Sequence, Class, dan Component

## Repository

Sumber kode: https://github.com/NiveFauzan/rpl-siakad

Branch utama:

- `main` — versi siap review dan deployment
- `develop` — sinkron dengan versi `main` saat rilis saat ini
