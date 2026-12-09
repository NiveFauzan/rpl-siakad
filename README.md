# SISTEM AKADEMIK — Kelompok 3 (RPL)

Aplikasi web **SISTEM AKADEMIK** yang dirancang untuk membantu pengelolaan data akademik, mata kuliah, jadwal perkuliahan, pengisian KRS/rencana studi, input serta rekap nilai, dan administrasi akademik secara terstruktur. Sistem ini dibangun dengan arsitektur **MVC (Model-View-Controller)** menggunakan **PHP Native** serta menyediakan hak akses terpisah untuk **Mahasiswa**, **Dosen**, dan **Admin Akademik**.

## Tech Stack
- **Arsitektur:** MVC (Model-View-Controller) — PHP Native
- **Frontend:** HTML5, CSS3, JavaScript (Desain UI/UX via Figma)
- **Backend:** PHP 8.x (OOP / Procedural Terstruktur)
- **Database:** MySQL Server (XAMPP)
- **Tools & Kolaborasi:** Google Antigravity, Git & GitHub

---

## Anggota Kelompok 3 & Pembagian Tugas
1. **Hanif Fauzan** — Project Manager, System Analyst & Database Engineer (perancangan kebutuhan, UML, skema database MySQL, serta koordinasi progres tim)
2. **Hang Fathih Aghna** — Backend & Logic Developer (pengembangan arsitektur MVC inti, autentikasi *multi-role*, pengelolaan KRS, jadwal, dan logika nilai)
3. **PUTRA TEGAR** — UI/UX Designer & Frontend Developer (desain antarmuka di Figma, *layout* responsif HTML/CSS/JS, serta halaman antarmuka Mahasiswa, Dosen, dan Admin)
4. **Muhammad Luthfi Syardi** — Quality Assurance, Integration & Technical Writer (pengujian fungsional/*black-box testing*, integrasi modul & *bug fixing*, serta penyusunan dokumentasi dan laporan RPL)

---

## Rencana Kerja Proyek (Pertemuan 7 – Pertemuan 14)
- **Pertemuan 7:** Analisis kebutuhan (*requirements*), penetapan ruang lingkup SISTEM AKADEMIK, & *setup* repositori/project GitHub tim.
- **Pertemuan 8:** Perancangan sistem menggunakan UML (*Use Case*, *Activity*, dan *Sequence Diagram* pendekatan B-C-E) serta perancangan skema *database*.
- **Pertemuan 9:** Desain antarmuka UI/UX & *prototype* interaktif menggunakan Figma.
- **Pertemuan 10:** *Setup database* MySQL Server, arsitektur MVC, koneksi *database*, autentikasi 3 *role* (Admin, Dosen, Mahasiswa), & master data akademik.
- **Pertemuan 11:** Pengembangan fitur KRS/jadwal kuliah, kehadiran/perkuliahan, & pengelolaan nilai.
- **Pertemuan 12:** Pengembangan *dashboard* Mahasiswa, panel Dosen, & panel Admin Akademik.
- **Pertemuan 13:** Pengujian sistem (*Black-Box Testing*), integrasi fitur, & perbaikan *bug*.
- **Pertemuan 14:** Finalisasi dokumen laporan RPL & pengumpulan proyek.

---

## Fitur Utama
1. **Manajemen Akun & Hak Akses**
   - Login dan manajemen akun berbasis peran (**Admin Akademik**, **Dosen**, dan **Mahasiswa**).
   - Pengelolaan data pengguna serta status keaktifan akun.
2. **Manajemen Master Akademik**
   - Pengelolaan data mahasiswa, dosen, program studi/kelas, tahun ajaran, dan mata kuliah.
3. **KRS & Jadwal Perkuliahan**
   - Pengaturan jadwal kuliah per mata kuliah/kelas.
   - Pengambilan/pengelolaan mata kuliah oleh mahasiswa dan pemantauan jadwal.
4. **Pengelolaan Nilai & Riwayat Studi**
   - Penginputan dan pembaruan nilai mata kuliah oleh dosen.
   - Rekap hasil studi dan riwayat akademik mahasiswa.
5. **Laporan & Rekap Akademik**
   - Rekap data akademik, rekap nilai, dan ringkasan aktivitas sistem untuk keperluan pelaporan.

---

## Rencana Struktur Folder Lengkap (Arsitektur MVC)
```text
sistem-akademik-kelompok3/
├── app/
│   ├── config/
│   │   ├── database.php           # Konfigurasi koneksi PHP ke MySQL Server
│   │   └── app.php                # Konfigurasi BASE_URL & konstanta global aplikasi
│   ├── core/
│   │   ├── Router.php             # Pengatur routing URL bersih ke Controller & Method
│   │   ├── Controller.php         # Base Controller (penghubung Model dan View)
│   │   └── Session.php            # Manajemen session, flash message, & proteksi role
│   ├── models/                    # Layer Model (Query & interaksi langsung ke tabel MySQL)
│   │   ├── UserModel.php          # Query tabel users (login, profil, manajemen role)
│   │   ├── MahasiswaModel.php     # Query tabel mahasiswa (biodata, angkatan, status)
│   │   ├── DosenModel.php         # Query tabel dosen (biodata, mata kuliah diampu)
│   │   ├── MatakuliahModel.php    # Query tabel mata_kuliah & jadwal_kuliah
│   │   ├── KrsModel.php           # Query tabel krs & detail_krs
│   │   └── NilaiModel.php         # Query tabel nilai & rekap hasil studi
│   └── controllers/               # Layer Controller (Logika bisnis & pemrosesan request)
│       ├── AuthController.php     # Proses login, logout, & validasi hak akses
│       ├── HomeController.php     # Halaman landing/beranda & informasi awal sistem
│       ├── MahasiswaController.php# Logika dashboard mahasiswa, KRS, jadwal, & lihat nilai
│       ├── DosenController.php    # Logika jadwal mengajar, daftar mahasiswa, & input nilai
│       └── AdminController.php    # Logika dashboard admin, master data, & rekap laporan
├── views/                         # Layer View (Antarmuka pengguna berbasis komponen)
│   ├── layouts/                   # Komponen tampilan reusable agar konsisten & tidak duplikat kode
│   │   ├── header.php             # Tag <head>, pemanggilan CSS global, & judul halaman
│   │   ├── navbar.php             # Navigasi atas & informasi profil pengguna aktif
│   │   ├── sidebar_panel.php      # Navigasi samping khusus panel Mahasiswa, Dosen, & Admin
│   │   └── footer.php             # Bagian bawah halaman & pemanggilan script JS
│   ├── auth/
│   │   └── login.php              # Halaman login terpadu (Admin, Dosen, Mahasiswa)
│   ├── mahasiswa/
│   │   ├── dashboard.php          # Ringkasan profil akademik & status studi mahasiswa
│   │   ├── krs.php                # Halaman pengisian & daftar KRS mahasiswa
│   │   ├── jadwal.php             # Halaman jadwal kuliah mahasiswa
│   │   └── nilai.php              # Halaman daftar nilai & rekap hasil studi
│   ├── dosen/
│   │   ├── dashboard.php          # Ringkasan jadwal mengajar & kelas aktif dosen
│   │   ├── jadwal_mengajar.php    # Daftar jadwal perkuliahan yang diampu dosen
│   │   └── input_nilai.php        # Form & tabel input/edit nilai mahasiswa
│   └── admin/
│       ├── dashboard.php          # Statistik keseluruhan sistem akademik
│       ├── kelola_mahasiswa.php   # Manajemen data mahasiswa
│       ├── kelola_dosen.php       # Manajemen data dosen
│       ├── kelola_matakuliah.php  # Manajemen mata kuliah & jadwal kuliah
│       └── rekap_laporan.php      # Rekap dan laporan data akademik
├── public/                        # Folder publik untuk seluruh aset statis (CSS, JS, Gambar)
│   ├── css/
│   │   ├── style.css              # Stylesheet utama (Design System Figma)
│   │   └── dashboard.css          # Stylesheet khusus panel Mahasiswa, Dosen, & Admin
│   ├── js/
│   │   └── main.js                # Script interaksi UI, validasi form, & tabel/filter
│   └── img/
│       ├── ui/                    # Ikon, logo, dan aset hasil ekspor Figma
│       └── profil/                # Foto profil pengguna/mahasiswa/dosen
├── database/
│   └── sistem_akademik.sql      # Skema database MySQL Server & data dummy awal
├── .htaccess                      # Aturan URL rewriting agar routing MVC rapi
├── index.php                      # Front Controller (titik masuk tunggal seluruh aplikasi)
└── README.md                      # Dokumentasi rencana & struktur proyek
