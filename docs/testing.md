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
