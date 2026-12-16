# Software Requirements Specification (SRS)
## Sistem Informasi Akademik (SIAKAD) — Kelompok 3

### 1. Pendahuluan

#### 1.1 Tujuan
Dokumen ini menjelaskan kebutuhan perangkat lunak **Sistem Informasi Akademik (SIAKAD)**, aplikasi berbasis web untuk mengelola data akademik: mahasiswa, dosen, mata kuliah, jadwal perkuliahan, pengisian KRS, presensi, dan nilai, serta penyajian laporan akademik.

#### 1.2 Ruang Lingkup
SIAKAD dibangun menggunakan framework **Yii2 (Advanced Project Template)** dengan arsitektur **MVC** dan mekanisme **RBAC** untuk pemisahan hak akses empat aktor.

#### 1.3 Definisi & Singkatan
| Istilah | Penjelasan |
|---|---|
| SIAKAD | Sistem Informasi Akademik |
| KRS | Kartu Rencana Studi |
| RBAC | Role-Based Access Control |
| SKS | Satuan Kredit Semester |
| SRS | Software Requirements Specification |

#### 1.4 Referensi
- Studi kasus proyek RPL (PDF)
- Dokumentasi Yii2: https://www.yiiframework.com/

### 2. Deskripsi Umum

#### 2.1 Perspektif Produk
SIAKAD merupakan aplikasi baru yang menggantikan proses manual/terpisah. Aplikasi terdiri dari dua portal:
- **Backend** — panel untuk Admin Akademik dan Kaprodi.
- **Frontend** — portal untuk Mahasiswa dan Dosen.

#### 2.2 Aktor (Pengguna)
| Aktor | Deskripsi |
|---|---|
| Admin Akademik | Mengelola seluruh data master, pengguna, jadwal, verifikasi KRS, dan laporan |
| Kaprodi | Mengelola data master, jadwal, verifikasi KRS, dan laporan |
| Dosen | Mengelola presensi dan nilai pada jadwal mengajarnya |
| Mahasiswa | Mengisi KRS, melihat jadwal, nilai, dan presensi |

Mahasiswa dan Dosen yang sudah terdaftar pada data master tetapi belum memiliki akun dapat mengajukan akun (klaim akun), namun tidak dapat menentukan role-nya sendiri — role ditetapkan sistem berdasarkan jenis pemohon.

#### 2.3 Lingkungan Operasi
- Web server: Apache (XAMPP)
- PHP 8.2, MySQL Server
- Browser modern (Chrome/Firefox/Edge)

### 3. Kebutuhan Fungsional

| ID | Kebutuhan | Aktor |
|---|---|---|
| F-01 | Sistem menyediakan login dengan username & password serta logout | Semua |
| F-02 | Sistem membatasi akses fitur berdasarkan role (RBAC) | Sistem |
| F-03 | Admin dapat mengelola akun pengguna (tambah, ubah, hapus, atur role) | Admin |
| F-04 | Admin/Kaprodi dapat mengelola data program studi | Admin, Kaprodi |
| F-05 | Admin/Kaprodi dapat mengelola data mahasiswa | Admin, Kaprodi |
| F-06 | Admin/Kaprodi dapat mengelola data dosen | Admin, Kaprodi |
| F-07 | Admin/Kaprodi dapat mengelola data mata kuliah | Admin, Kaprodi |
| F-08 | Admin/Kaprodi dapat mengelola tahun ajaran | Admin, Kaprodi |
| F-09 | Admin/Kaprodi dapat mengelola jadwal perkuliahan | Admin, Kaprodi |
| F-10 | Mahasiswa dapat mengisi KRS (tambah/hapus mata kuliah) | Mahasiswa |
| F-11 | Mahasiswa dapat mengajukan KRS untuk diverifikasi | Mahasiswa |
| F-12 | Admin/Kaprodi dapat menyetujui/menolak KRS | Admin, Kaprodi |
| F-13 | Mahasiswa dapat melihat jadwal kuliah | Mahasiswa |
| F-14 | Dosen dapat melihat jadwal mengajar | Dosen |
| F-15 | Dosen dapat menginput presensi mahasiswa | Dosen |
| F-16 | Dosen dapat menginput nilai mahasiswa | Dosen |
| F-17 | Mahasiswa dapat melihat nilai dan IPK | Mahasiswa |
| F-18 | Mahasiswa dapat melihat riwayat presensi | Mahasiswa |
| F-19 | Admin/Kaprodi dapat melihat rekap nilai & presensi | Admin, Kaprodi |
| F-20 | Admin/Kaprodi dapat melihat rekap mahasiswa per prodi | Admin, Kaprodi |
| F-21 | Pemohon (mahasiswa/dosen terdaftar) dapat mengajukan akun dengan verifikasi NIM/NIDN | Mahasiswa, Dosen |
| F-22 | Admin dapat menyetujui atau menolak pengajuan akun; role ditentukan sistem dari jenis pemohon | Admin |
| F-23 | Admin dapat melihat jumlah pengajuan akun yang menunggu verifikasi pada dashboard dan menu | Admin |

### 4. Kebutuhan Non-Fungsional

| ID | Kategori | Kebutuhan |
|---|---|---|
| N-01 | Keamanan | Password ter-hash (bcrypt) dan proteksi CSRF |
| N-02 | Keamanan | Otorisasi berbasis RBAC pada setiap modul |
| N-03 | Usability | Antarmuka responsif dengan tema AdminLTE 3 |
| N-04 | Usability | Bahasa antarmuka Bahasa Indonesia |
| N-05 | Performance | Halaman utama merespons < 2 detik pada kondisi normal |
| N-06 | Portabilitas | Berjalan pada XAMPP (Apache + MySQL) |
| N-07 | Maintainability | Arsitektur MVC terstruktur (Yii2 Advanced) |

### 5. Kebutuhan Antarmuka
1. **Login** — halaman autentikasi untuk keempat aktor.
2. **Dashboard** — ringkasan statistik dan akses cepat.
3. **Data Management** — CRUD master data (AdminLTE GridView + form).
4. **Transaction** — pengisian KRS, input presensi & nilai.
5. **Report** — rekap nilai, presensi, dan data akademik.
6. **Pengajuan Akun** — formulir klaim akun untuk mahasiswa/dosen dan halaman verifikasi untuk Admin Akademik.

### 6. Diagram UML
Diagram lengkap tersedia pada folder `docs/uml/`:
- Use Case Diagram
- Activity Diagram (Pengisian KRS)
- Sequence Diagram (Login, KRS, Nilai — konsep Boundary-Control-Entity)
- Class Diagram
- Component Diagram
- Deployment Diagram
