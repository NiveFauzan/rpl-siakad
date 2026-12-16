# Laporan Akhir Proyek RPL — Sistem Informasi Akademik (SIAKAD)
## Kelompok 3

### 1. Ringkasan Proyek
Proyek ini mengembangkan **Sistem Informasi Akademik (SIAKAD)** berbasis web menggunakan framework **Yii2** untuk mengelola data akademik, jadwal perkuliahan, pengisian KRS, presensi, dan nilai, serta laporan akademik bagi empat aktor: **Admin Akademik**, **Kaprodi**, **Dosen**, dan **Mahasiswa**.

### 2. Tim & Peran
| Anggota | Peran |
|---|---|
| Hanif Fauzan | Project Manager, System Analyst & Database Engineer |
| Hang Fathih Aghna | Backend & Logic Developer |
| PUTRA TEGAR | UI/UX Designer & Frontend Developer |
| Muhammad Luthfi Syardi | QA, Integration & Technical Writer |

### 3. Teknologi
- **Framework:** Yii2 (Advanced Template), PHP 8.2
- **Database:** MySQL (XAMPP)
- **UI:** AdminLTE 3 (Bootstrap 4), Bahasa Indonesia
- **Keamanan:** RBAC (DbManager), password bcrypt, CSRF

### 4. Hasil / Deliverable
| No | Deliverable | Keterangan |
|---|---|---|
| 1 | Dokumen SRS | `docs/SRS.md` |
| 2 | Enam diagram UML | `docs/uml/` (`.puml` + `.png`) |
| 3 | Desain interface (Figma) | `docs/design/design-system.md` + mockup AdminLTE |
| 4 | Repository GitHub | https://github.com/NiveFauzan/rpl-siakad |
| 5 | Bukti kolaborasi | Commit per anggota, branch, issues, pull request |
| 6 | Prototype aplikasi | Backend & Frontend berjalan di XAMPP |
| 7 | Laporan akhir RPL | Dokumen ini |

### 5. Fitur yang Diimplementasikan
1. Login multi-role (RBAC) — 4 aktor.
2. CRUD master data: prodi, mahasiswa, dosen, mata kuliah, tahun ajaran, jadwal.
3. Pengisian KRS mahasiswa + verifikasi admin/kaprodi.
4. Input presensi & nilai oleh dosen.
5. Lihat jadwal, nilai, IPK, dan presensi oleh mahasiswa.
6. Laporan rekap nilai, presensi, dan mahasiswa per prodi.
7. Pengajuan akun (klaim akun dengan verifikasi Admin).

### 6. Panduan Menjalankan
```bash
composer install
php yii migrate
php yii migrate --migrationPath=@yii/rbac/migrations
php yii migrate
```
- Backend: `http://localhost/rpl-siakad/backend/web/`
- Frontend: `http://localhost/rpl-siakad/frontend/web/`

### 7. Kesimpulan
SIAKAD berhasil dibangun sesuai kebutuhan studi kasus, dengan pemisahan hak akses empat aktor, alur KRS yang terintegrasi, pengelolaan presensi & nilai, serta laporan akademik. Seluruh deliverable RPL (SRS, UML, desain, kolaborasi GitHub, prototype, dan laporan) telah dilengkapi.
