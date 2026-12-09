# Design System — SIAKAD (Figma Reference)

Dokumen ini merupakan referensi **design system** untuk implementasi antarmuka SIAKAD di Figma maupun hasil ekspor ke HTML/CSS (AdminLTE 3).

## 1. Warna (Color)

| Token | Hex | Penggunaan |
|---|---|---|
| Primary | `#0d6efd` | Aksi utama, link, elemen aktif |
| Secondary | `#6c757d` | Teks sekunder, tombol sekunder |
| Success | `#198754` | Status sukses, KRS disetujui, hadir |
| Warning | `#ffc107` | Peringatan, KRS diajukan |
| Danger | `#dc3545` | Hapus, error, KRS ditolak, alpha |
| Info | `#0dcaf0` | Info, status izin |
| Dark sidebar | `#343a40` | Sidebar (AdminLTE sidebar-dark-primary) |
| Background | `#f4f6f9` | Latar konten |

## 2. Typography
- **Font family:** `Source Sans Pro`, fallback `-apple-system, Segoe UI, Roboto, Arial`.
- **Heading 1 (h1):** 1.75rem, semi-bold.
- **Body:** 1rem / 1.6 line-height.
- **Small/label:** 0.875rem, warna secondary.

## 3. Button
| Varian | Kelas | Contoh |
|---|---|---|
| Primary | `.btn.btn-primary` | Simpan, Masuk |
| Success | `.btn.btn-success` | Tambah, Setujui |
| Warning | `.btn.btn-warning` | Ubah |
| Danger | `.btn.btn-danger` | Hapus, Tolak |
| Default | `.btn.btn-default` | Batal |

## 4. Komponen Halaman (Sesuai ketentuan Figma)
| No | Komponen | Output |
|---|---|---|
| 1 | Design System | Warna, typography, button (dokumen ini) |
| 2 | Login & Register | Halaman autentikasi (login-box AdminLTE) |
| 3 | Dashboard | Halaman utama (info-box, small-box, card) |
| 4 | Data Management | CRUD data (GridView + form) |
| 5 | Transaction | Proses utama (isi KRS, presensi, nilai) |
| 6 | Report | Halaman laporan (tabel rekap) |
| 7 | Prototype | Navigasi antarhalaman (sidebar AdminLTE) |

## 5. Catatan Implementasi Figma
- Mockup halaman mengikuti struktur layout **AdminLTE 3** (`sidebar-dark-primary` + `content-wrapper`).
- Ekspor aset (ikon, logo) dapat dilakukan dari Figma ke `frontend/web/` dan `backend/web/`.
- File asli Figma (`SIAKAD.fig`) disimpan pada akun Figma tim; tautan disertakan pada laporan akhir.
