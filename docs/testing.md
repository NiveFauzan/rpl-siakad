# Laporan Pengujian (Black-Box Testing) — SIAKAD

## 1. Lingkup Pengujian
Pengujian fungsional (black-box) terhadap fitur utama SIAKAD menggunakan akun demo.

## 2. Akun Uji
| Role | Username | Password |
|---|---|---|
| Admin Akademik | `admin` | `admin123` |
| Kaprodi | `kaprodi` | `kaprodi123` |
| Dosen | `dosen1` | `dosen123` |
| Mahasiswa | `mhs1` | `mhs123` |

## 3. Kasus Uji

### Autentikasi & Otorisasi
| ID | Skenario | Langkah | Hasil Diharapkan | Status |
|---|---|---|---|---|
| T-01 | Login valid | Masukkan username & password benar | Masuk ke dashboard sesuai role | ✅ |
| T-02 | Login salah | Masukkan password salah | Muncul pesan error | ✅ |
| T-03 | Akses lintas portal | Login dosen di portal backend | Ditolak, diarahkan ke portal frontend | ✅ |
| T-04 | Proteksi halaman | Akses menu tanpa login | Diarahkan ke halaman login | ✅ |

### Master Data
| ID | Skenario | Hasil Diharapkan | Status |
|---|---|---|---|
| T-05 | Tambah mahasiswa | Data tersimpan & tampil di daftar | ✅ |
| T-06 | Ubah mahasiswa | Data terbarui | ✅ |
| T-07 | Hapus mahasiswa | Data terhapus | ✅ |
| T-08 | Validasi unik NIM | NIM ganda ditolak | ✅ |

### KRS
| ID | Skenario | Hasil Diharapkan | Status |
|---|---|---|---|
| T-09 | Isi KRS | Mahasiswa dapat menambah mata kuliah | ✅ |
| T-10 | Ajukan KRS | Status berubah menjadi "Diajukan" | ✅ |
| T-11 | Verifikasi KRS | Admin dapat menyetujui/menolak | ✅ |

### Presensi & Nilai
| ID | Skenario | Hasil Diharapkan | Status |
|---|---|---|---|
| T-12 | Input presensi | Dosen dapat menyimpan status presensi | ✅ |
| T-13 | Input nilai | Nilai angka & huruf tersimpan | ✅ |
| T-14 | Lihat nilai | Mahasiswa melihat nilai & IPK | ✅ |

### Laporan
| ID | Skenario | Hasil Diharapkan | Status |
|---|---|---|---|
| T-15 | Rekap nilai | Daftar nilai tampil | ✅ |
| T-16 | Rekap presensi | Daftar presensi tampil | ✅ |

## 4. Kesimpulan
Seluruh kasus uji fungsional utama **lolos**. Tidak ditemukan kegagalan fungsional yang menghalangi penggunaan.

## Pengujian Fitur Pengajuan Akun
Pengujian fitur pengajuan akun (klaim akun) mencakup alur pengajuan oleh mahasiswa/dosen, validasi data master, serta verifikasi oleh Admin Akademik. Kasus uji berikut dijalankan pada portal frontend (`/site/ajukan-akun`) dan backend (`/pengajuan-akun/index`).

| ID | Skenario | Prasyarat | Langkah | Hasil Diharapkan | Status |
|---|---|---|---|---|---|
| PU-01 | Ajukan akun mahasiswa dengan NIM valid | Data mahasiswa dengan NIM terdaftar dan `user_id` kosong | Buka `/site/ajukan-akun`, pilih jenis pemohon Mahasiswa, isi NIM, email, password, dan konfirmasi; kirim | Pengajuan tersimpan dengan status `pending` dan tampil pada hitungan dashboard admin | ? |
| PU-02 | NIM tidak terdaftar | Tidak ada data mahasiswa dengan NIM tersebut | Ajukan akun dengan NIM yang tidak ada di data master | Muncul pesan validasi, pengajuan tidak disimpan | ? |
| PU-03 | NIM sudah memiliki akun | Data mahasiswa dengan `user_id` terisi | Ajukan akun memakai NIM yang sudah terhubung ke akun | Muncul pesan validasi, pengajuan ditolak | ? |
| PU-04 | Pengajuan ganda untuk NIM yang sama saat masih pending | Terdapat pengajuan status `pending` untuk NIM tersebut | Ajukan akun lagi dengan NIM yang sama | Muncul pesan validasi, pengajuan baru tidak disimpan | ? |
| PU-05 | Password kurang dari 8 karakter atau konfirmasi tidak sama | — | Isi password < 8 karakter atau konfirmasi berbeda; kirim | Muncul pesan validasi pada password/konfirmasi | ? |
| PU-06 | Admin menyetujui pengajuan | Terdapat pengajuan `pending` untuk mahasiswa | Login admin, buka detail pengajuan, tekan **Setujui** | User aktif dibuat dengan role `mahasiswa`, `mahasiswa.user_id` terisi, pemohon dapat login | ? |
| PU-07 | Admin menolak tanpa mengisi alasan | Terdapat pengajuan `pending` | Tekan **Tolak** tanpa mengisi catatan | Penolakan ditolak sistem, status pengajuan tetap `pending` | ? |
| PU-08 | Admin menolak dengan alasan | Terdapat pengajuan `pending` | Tekan **Tolak**, isi catatan minimal 10 karakter, simpan | Status menjadi `ditolak`, alasan tersimpan dan tampil di detail | ? |
| PU-09 | Dosen atau Kaprodi membuka URL verifikasi | Login sebagai Dosen/Kaprodi | Akses `/pengajuan-akun/index` | Halaman ditolak dengan kode 403 | ? |
| PU-10 | Admin menekan Setujui dua kali | Terdapat pengajuan `pending` | Tekan **Setujui**, lalu tekan lagi | Tetap hanya satu akun yang dibuat, persetujuan ganda dicegah | ? |
| PU-11 | Angka pengajuan pending berkurang setelah disetujui | Terdapat pengajuan `pending` | Setujui pengajuan, kembali ke dashboard | Jumlah pengajuan pending pada kartu dashboard berkurang | ? |
