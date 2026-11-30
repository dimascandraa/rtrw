# Sitemap dan Navigasi per Role: Sistem Informasi RT/RW

Dokumen ini memuat **peta halaman (sitemap)** dan **navigasi menurut peran (role)**. Isinya melengkapi desain di folder `01-desain-modul-menu` dan `02-desain-fitur`, yang saat ini memperlihatkan tampilan **admin** (semua menu terlihat).

> **Catatan penting:** pembagian akses di dokumen ini adalah **usulan awal** yang disusun dari deskripsi fitur dan ERD (`peran`, `izin_akses`, `peran_izin_akses`, `penugasan_pengguna`). Belum menjadi keputusan resmi tim. Sebaiknya disepakati bersama dan disamakan dengan data `izin_akses` di `seed.sql`.

## Daftar Isi

1. [Peran Pengguna](#1-peran-pengguna)
2. [Sitemap Keseluruhan](#2-sitemap-keseluruhan)
3. [Matriks Peran terhadap Modul](#3-matriks-peran-terhadap-modul)
4. [Matriks Peran terhadap Fitur](#4-matriks-peran-terhadap-fitur)
5. [Navigasi per Role](#5-navigasi-per-role)
6. [Cakupan Data dan Wilayah](#6-cakupan-data-dan-wilayah)
7. [Catatan](#7-catatan)

---

## 1. Peran Pengguna

| Peran | Gambaran tugas | Perangkat yang umum dipakai |
|---|---|---|
| **Warga** | Melihat dan membayar tagihan, mengajukan surat, melapor, membaca pengumuman | HP (Mobile) |
| **Bendahara** | Mengelola iuran, tagihan, verifikasi pembayaran, dan kas | Web, HP |
| **Pengurus** | Mengelola data warga, memproses surat, pengumuman, dan kegiatan | Web, HP |
| **Ketua RT/RW** | Menyetujui surat, memantau keuangan dan laporan | HP, Web |
| **Admin Perumahan** | Mengelola akun, peran, data, dan cadangan untuk satu organisasi | Web, Desktop |
| **Super Admin** | Mengelola seluruh organisasi pada platform | Web, Desktop |

---

## 2. Sitemap Keseluruhan

Peta halaman dari sisi sistem (semua halaman yang ada). Tiap peran hanya melihat sebagian, lihat bagian 5.

```mermaid
flowchart LR
  L["Login"] --> B["Beranda"]
  L --> LP["Lupa kata sandi"]
  L --> RG["Registrasi warga"]

  B --> M0["Dashboard & Laporan"]
  B --> M1["Manajemen Data Warga"]
  B --> M2["Keuangan RT/RW"]
  B --> M3["Administrasi Surat"]
  B --> M4["Layanan Warga"]
  B --> M5["Informasi & Komunikasi"]
  B --> M6["Sosial & Kegiatan"]
  B --> M7["Keamanan & Lingkungan"]
  B --> M8["Registrasi & Akses"]
  B --> M9["Keamanan Akun"]
  B --> M10["Manajemen Platform"]
  M0 --> F0["Dashboard statistik interaktif"]
  M0 --> F1["Laporan PDF/Excel"]
  M1 --> F2["Data warga & kepala keluarga"]
  M1 --> F3["Mutasi dan riwayat warga"]
  M2 --> F4["Kategori dan aturan iuran"]
  M2 --> F5["Tagihan otomatis"]
  M2 --> F6["Pembayaran QRIS/transfer/tunai"]
  M2 --> F7["Verifikasi bukti pembayaran"]
  M2 --> F8["Riwayat pembayaran & kuitansi"]
  M2 --> F9["Kas masuk dan pengeluaran"]
  M2 --> F10["Pengingat iuran/tunggakan"]
  M3 --> F11["Pengajuan surat online"]
  M3 --> F12["Verifikasi dan persetujuan surat"]
  M4 --> F13["Survei kepuasan warga"]
  M5 --> F14["Pengumuman RT/RW"]
  M5 --> F15["Notifikasi aplikasi"]
  M6 --> F16["Jadwal kegiatan/kerja bakti"]
  M7 --> F17["Laporan keluhan/kejadian"]
  M7 --> F18["Kontak darurat/direktori layanan"]
  M8 --> F19["Registrasi warga"]
  M8 --> F20["Verifikasi akun oleh Admin"]
  M8 --> F21["Manajemen peran dan hak akses"]
  M9 --> F22["Riwayat aktivitas/audit log"]
  M9 --> F23["Manajemen sesi/perangkat"]
  M10 --> F24["Multi-RT/RW"]
  M10 --> F25["Ekspor dan backup data"]
```

**Catatan sitemap:** *Registrasi warga* dan *Lupa kata sandi* dapat dibuka **sebelum login**. Registrasi warga dihitung sebagai fitur modul *Registrasi & Akses*, tetapi ditampilkan juga dari halaman login.

---

## 3. Matriks Peran terhadap Modul

✔ = peran memiliki akses ke minimal satu fitur pada modul tersebut. Jumlah dalam kurung = jumlah fitur yang bisa diakses.


| Modul | Warga | Bendahara | Pengurus | Ketua RT/RW | Admin Perumahan | Super Admin |
|---|---|---|---|---|---|---|
| Dashboard & Laporan | – | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) |
| Manajemen Data Warga | ✔ (1/2) | ✔ (1/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) |
| Keuangan RT/RW | ✔ (5/7) | ✔ (7/7) | ✔ (3/7) | ✔ (7/7) | ✔ (7/7) | ✔ (7/7) |
| Administrasi Surat | ✔ (1/2) | – | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) |
| Layanan Warga | ✔ (1/1) | – | ✔ (1/1) | ✔ (1/1) | ✔ (1/1) | ✔ (1/1) |
| Informasi & Komunikasi | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) |
| Sosial & Kegiatan | ✔ (1/1) | ✔ (1/1) | ✔ (1/1) | ✔ (1/1) | ✔ (1/1) | ✔ (1/1) |
| Keamanan & Lingkungan | ✔ (2/2) | ✔ (1/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) | ✔ (2/2) |
| Registrasi & Akses | – | – | – | – | ✔ (2/3) | ✔ (2/3) |
| Keamanan Akun | ✔ (1/2) | ✔ (1/2) | ✔ (1/2) | ✔ (1/2) | ✔ (2/2) | ✔ (2/2) |
| Manajemen Platform | – | – | – | – | ✔ (1/2) | ✔ (2/2) |

*Registrasi warga* bersifat publik sehingga tidak dihitung pada kolom peran.

---

## 4. Matriks Peran terhadap Fitur

**Keterangan kode:**

| Kode | Arti |
|---|---|
| `L` | Lihat |
| `K` | Kelola (tambah, ubah, hapus, atau buat) |
| `S` | Setujui, verifikasi, atau terbitkan |
| `*` | Terbatas pada data milik sendiri atau wilayah penugasannya |
| `P` | Publik, dapat diakses tanpa login |
| `–` | Tidak ada akses |

| Modul | Fitur | Warga | Bendahara | Pengurus | Ketua RT/RW | Admin Perumahan | Super Admin |
|---|---|---|---|---|---|---|---|
| Dashboard & Laporan | Dashboard statistik interaktif | – | `L*` | `L*` | `L*` | `L` | `L` |
|  | Laporan PDF/Excel | – | `K*` | `L*` | `L*` | `K` | `K` |
| Manajemen Data Warga | Data warga & kepala keluarga | `L*` | `L*` | `K*` | `K*` | `K` | `K` |
|  | Mutasi dan riwayat warga | – | – | `K*` | `K*` | `K` | `K` |
| Keuangan RT/RW | Kategori dan aturan iuran | – | `K*` | `L*` | `L*` | `K` | `K` |
|  | Tagihan otomatis | `L*` | `K*` | `L*` | `L*` | `K` | `K` |
|  | Pembayaran QRIS/transfer/tunai | `K*` | `K*` | – | `L*` | `K` | `K` |
|  | Verifikasi bukti pembayaran | `K*` | `S*` | – | `L*` | `S` | `S` |
|  | Riwayat pembayaran & kuitansi | `L*` | `L*` | – | `L*` | `L` | `L` |
|  | Kas masuk dan pengeluaran | – | `K*` | – | `L*` | `L` | `L` |
|  | Pengingat iuran/tunggakan | `L*` | `K*` | `L*` | `L*` | `K` | `K` |
| Administrasi Surat | Pengajuan surat online | `K*` | – | `L*` | `L*` | `L` | `L` |
|  | Verifikasi dan persetujuan surat | – | – | `K*` | `S*` | `S` | `S` |
| Layanan Warga | Survei kepuasan warga | `K*` | – | `K*` | `K*` | `K` | `K` |
| Informasi & Komunikasi | Pengumuman RT/RW | `L*` | `L*` | `K*` | `K*` | `K` | `K` |
|  | Notifikasi aplikasi | `L*` | `L*` | `L*` | `L*` | `K` | `K` |
| Sosial & Kegiatan | Jadwal kegiatan/kerja bakti | `L*` | `L*` | `K*` | `K*` | `K` | `K` |
| Keamanan & Lingkungan | Laporan keluhan/kejadian | `K*` | – | `K*` | `K*` | `K` | `K` |
|  | Kontak darurat/direktori layanan | `L` | `L` | `K*` | `K*` | `K` | `K` |
| Registrasi & Akses | Registrasi warga | `P` | – | – | – | – | – |
|  | Verifikasi akun oleh Admin | – | – | – | – | `S` | `S` |
|  | Manajemen peran dan hak akses | – | – | – | – | `K` | `K` |
| Keamanan Akun | Riwayat aktivitas/audit log | – | – | – | – | `L` | `L` |
|  | Manajemen sesi/perangkat | `K*` | `K*` | `K*` | `K*` | `K*` | `K*` |
| Manajemen Platform | Multi-RT/RW | – | – | – | – | – | `K` |
|  | Ekspor dan backup data | – | – | – | – | `K*` | `K` |

---

## 5. Navigasi per Role

Sidebar tiap peran hanya memuat modul yang punya fitur yang boleh diakses. Beranda juga berbeda isinya.


### 5.1 Warga

**Isi Beranda:** Ringkasan tagihan keluarga sendiri, pengumuman terbaru, dan jadwal kegiatan terdekat.

**Menu di sidebar:**

- **Manajemen Data Warga**: Data warga & kepala keluarga
- **Keuangan RT/RW**: Tagihan otomatis, Pembayaran QRIS/transfer/tunai, Verifikasi bukti pembayaran, Riwayat pembayaran & kuitansi, Pengingat iuran/tunggakan
- **Administrasi Surat**: Pengajuan surat online
- **Layanan Warga**: Survei kepuasan warga
- **Informasi & Komunikasi**: Pengumuman RT/RW, Notifikasi aplikasi
- **Sosial & Kegiatan**: Jadwal kegiatan/kerja bakti
- **Keamanan & Lingkungan**: Laporan keluhan/kejadian, Kontak darurat/direktori layanan
- **Keamanan Akun**: Manajemen sesi/perangkat

```mermaid
flowchart LR
  B(["Beranda Warga"])
  B --> M1["Manajemen Data Warga"]
  M1 --> F2["Data warga & kepala keluarga"]
  B --> M2["Keuangan RT/RW"]
  M2 --> F5["Tagihan otomatis"]
  M2 --> F6["Pembayaran QRIS/transfer/tunai"]
  M2 --> F7["Verifikasi bukti pembayaran"]
  M2 --> F8["Riwayat pembayaran & kuitansi"]
  M2 --> F10["Pengingat iuran/tunggakan"]
  B --> M3["Administrasi Surat"]
  M3 --> F11["Pengajuan surat online"]
  B --> M4["Layanan Warga"]
  M4 --> F13["Survei kepuasan warga"]
  B --> M5["Informasi & Komunikasi"]
  M5 --> F14["Pengumuman RT/RW"]
  M5 --> F15["Notifikasi aplikasi"]
  B --> M6["Sosial & Kegiatan"]
  M6 --> F16["Jadwal kegiatan/kerja bakti"]
  B --> M7["Keamanan & Lingkungan"]
  M7 --> F17["Laporan keluhan/kejadian"]
  M7 --> F18["Kontak darurat/direktori layanan"]
  B --> M9["Keamanan Akun"]
  M9 --> F23["Manajemen sesi/perangkat"]
```

### 5.2 Bendahara

**Isi Beranda:** Saldo kas, tagihan lunas dan belum, bukti pembayaran yang menunggu verifikasi.

**Menu di sidebar:**

- **Dashboard & Laporan**: Dashboard statistik interaktif, Laporan PDF/Excel
- **Manajemen Data Warga**: Data warga & kepala keluarga
- **Keuangan RT/RW**: Kategori dan aturan iuran, Tagihan otomatis, Pembayaran QRIS/transfer/tunai, Verifikasi bukti pembayaran, Riwayat pembayaran & kuitansi, Kas masuk dan pengeluaran, Pengingat iuran/tunggakan
- **Informasi & Komunikasi**: Pengumuman RT/RW, Notifikasi aplikasi
- **Sosial & Kegiatan**: Jadwal kegiatan/kerja bakti
- **Keamanan & Lingkungan**: Kontak darurat/direktori layanan
- **Keamanan Akun**: Manajemen sesi/perangkat

```mermaid
flowchart LR
  B(["Beranda Bendahara"])
  B --> M0["Dashboard & Laporan"]
  M0 --> F0["Dashboard statistik interaktif"]
  M0 --> F1["Laporan PDF/Excel"]
  B --> M1["Manajemen Data Warga"]
  M1 --> F2["Data warga & kepala keluarga"]
  B --> M2["Keuangan RT/RW"]
  M2 --> F4["Kategori dan aturan iuran"]
  M2 --> F5["Tagihan otomatis"]
  M2 --> F6["Pembayaran QRIS/transfer/tunai"]
  M2 --> F7["Verifikasi bukti pembayaran"]
  M2 --> F8["Riwayat pembayaran & kuitansi"]
  M2 --> F9["Kas masuk dan pengeluaran"]
  M2 --> F10["Pengingat iuran/tunggakan"]
  B --> M5["Informasi & Komunikasi"]
  M5 --> F14["Pengumuman RT/RW"]
  M5 --> F15["Notifikasi aplikasi"]
  B --> M6["Sosial & Kegiatan"]
  M6 --> F16["Jadwal kegiatan/kerja bakti"]
  B --> M7["Keamanan & Lingkungan"]
  M7 --> F18["Kontak darurat/direktori layanan"]
  B --> M9["Keamanan Akun"]
  M9 --> F23["Manajemen sesi/perangkat"]
```

### 5.3 Pengurus

**Isi Beranda:** Pengajuan surat dan laporan keluhan yang menunggu, kegiatan terdekat.

**Menu di sidebar:**

- **Dashboard & Laporan**: Dashboard statistik interaktif, Laporan PDF/Excel
- **Manajemen Data Warga**: Data warga & kepala keluarga, Mutasi dan riwayat warga
- **Keuangan RT/RW**: Kategori dan aturan iuran, Tagihan otomatis, Pengingat iuran/tunggakan
- **Administrasi Surat**: Pengajuan surat online, Verifikasi dan persetujuan surat
- **Layanan Warga**: Survei kepuasan warga
- **Informasi & Komunikasi**: Pengumuman RT/RW, Notifikasi aplikasi
- **Sosial & Kegiatan**: Jadwal kegiatan/kerja bakti
- **Keamanan & Lingkungan**: Laporan keluhan/kejadian, Kontak darurat/direktori layanan
- **Keamanan Akun**: Manajemen sesi/perangkat

```mermaid
flowchart LR
  B(["Beranda Pengurus"])
  B --> M0["Dashboard & Laporan"]
  M0 --> F0["Dashboard statistik interaktif"]
  M0 --> F1["Laporan PDF/Excel"]
  B --> M1["Manajemen Data Warga"]
  M1 --> F2["Data warga & kepala keluarga"]
  M1 --> F3["Mutasi dan riwayat warga"]
  B --> M2["Keuangan RT/RW"]
  M2 --> F4["Kategori dan aturan iuran"]
  M2 --> F5["Tagihan otomatis"]
  M2 --> F10["Pengingat iuran/tunggakan"]
  B --> M3["Administrasi Surat"]
  M3 --> F11["Pengajuan surat online"]
  M3 --> F12["Verifikasi dan persetujuan surat"]
  B --> M4["Layanan Warga"]
  M4 --> F13["Survei kepuasan warga"]
  B --> M5["Informasi & Komunikasi"]
  M5 --> F14["Pengumuman RT/RW"]
  M5 --> F15["Notifikasi aplikasi"]
  B --> M6["Sosial & Kegiatan"]
  M6 --> F16["Jadwal kegiatan/kerja bakti"]
  B --> M7["Keamanan & Lingkungan"]
  M7 --> F17["Laporan keluhan/kejadian"]
  M7 --> F18["Kontak darurat/direktori layanan"]
  B --> M9["Keamanan Akun"]
  M9 --> F23["Manajemen sesi/perangkat"]
```

### 5.4 Ketua RT/RW

**Isi Beranda:** Surat menunggu persetujuan, ringkasan keuangan, laporan kejadian.

**Menu di sidebar:**

- **Dashboard & Laporan**: Dashboard statistik interaktif, Laporan PDF/Excel
- **Manajemen Data Warga**: Data warga & kepala keluarga, Mutasi dan riwayat warga
- **Keuangan RT/RW**: Kategori dan aturan iuran, Tagihan otomatis, Pembayaran QRIS/transfer/tunai, Verifikasi bukti pembayaran, Riwayat pembayaran & kuitansi, Kas masuk dan pengeluaran, Pengingat iuran/tunggakan
- **Administrasi Surat**: Pengajuan surat online, Verifikasi dan persetujuan surat
- **Layanan Warga**: Survei kepuasan warga
- **Informasi & Komunikasi**: Pengumuman RT/RW, Notifikasi aplikasi
- **Sosial & Kegiatan**: Jadwal kegiatan/kerja bakti
- **Keamanan & Lingkungan**: Laporan keluhan/kejadian, Kontak darurat/direktori layanan
- **Keamanan Akun**: Manajemen sesi/perangkat

```mermaid
flowchart LR
  B(["Beranda Ketua RT/RW"])
  B --> M0["Dashboard & Laporan"]
  M0 --> F0["Dashboard statistik interaktif"]
  M0 --> F1["Laporan PDF/Excel"]
  B --> M1["Manajemen Data Warga"]
  M1 --> F2["Data warga & kepala keluarga"]
  M1 --> F3["Mutasi dan riwayat warga"]
  B --> M2["Keuangan RT/RW"]
  M2 --> F4["Kategori dan aturan iuran"]
  M2 --> F5["Tagihan otomatis"]
  M2 --> F6["Pembayaran QRIS/transfer/tunai"]
  M2 --> F7["Verifikasi bukti pembayaran"]
  M2 --> F8["Riwayat pembayaran & kuitansi"]
  M2 --> F9["Kas masuk dan pengeluaran"]
  M2 --> F10["Pengingat iuran/tunggakan"]
  B --> M3["Administrasi Surat"]
  M3 --> F11["Pengajuan surat online"]
  M3 --> F12["Verifikasi dan persetujuan surat"]
  B --> M4["Layanan Warga"]
  M4 --> F13["Survei kepuasan warga"]
  B --> M5["Informasi & Komunikasi"]
  M5 --> F14["Pengumuman RT/RW"]
  M5 --> F15["Notifikasi aplikasi"]
  B --> M6["Sosial & Kegiatan"]
  M6 --> F16["Jadwal kegiatan/kerja bakti"]
  B --> M7["Keamanan & Lingkungan"]
  M7 --> F17["Laporan keluhan/kejadian"]
  M7 --> F18["Kontak darurat/direktori layanan"]
  B --> M9["Keamanan Akun"]
  M9 --> F23["Manajemen sesi/perangkat"]
```

### 5.5 Admin Perumahan

**Isi Beranda:** Pendaftar menunggu verifikasi, ringkasan data warga dan keuangan organisasi.

**Menu di sidebar:**

- **Dashboard & Laporan**: Dashboard statistik interaktif, Laporan PDF/Excel
- **Manajemen Data Warga**: Data warga & kepala keluarga, Mutasi dan riwayat warga
- **Keuangan RT/RW**: Kategori dan aturan iuran, Tagihan otomatis, Pembayaran QRIS/transfer/tunai, Verifikasi bukti pembayaran, Riwayat pembayaran & kuitansi, Kas masuk dan pengeluaran, Pengingat iuran/tunggakan
- **Administrasi Surat**: Pengajuan surat online, Verifikasi dan persetujuan surat
- **Layanan Warga**: Survei kepuasan warga
- **Informasi & Komunikasi**: Pengumuman RT/RW, Notifikasi aplikasi
- **Sosial & Kegiatan**: Jadwal kegiatan/kerja bakti
- **Keamanan & Lingkungan**: Laporan keluhan/kejadian, Kontak darurat/direktori layanan
- **Registrasi & Akses**: Verifikasi akun oleh Admin, Manajemen peran dan hak akses
- **Keamanan Akun**: Riwayat aktivitas/audit log, Manajemen sesi/perangkat
- **Manajemen Platform**: Ekspor dan backup data

```mermaid
flowchart LR
  B(["Beranda Admin Perumahan"])
  B --> M0["Dashboard & Laporan"]
  M0 --> F0["Dashboard statistik interaktif"]
  M0 --> F1["Laporan PDF/Excel"]
  B --> M1["Manajemen Data Warga"]
  M1 --> F2["Data warga & kepala keluarga"]
  M1 --> F3["Mutasi dan riwayat warga"]
  B --> M2["Keuangan RT/RW"]
  M2 --> F4["Kategori dan aturan iuran"]
  M2 --> F5["Tagihan otomatis"]
  M2 --> F6["Pembayaran QRIS/transfer/tunai"]
  M2 --> F7["Verifikasi bukti pembayaran"]
  M2 --> F8["Riwayat pembayaran & kuitansi"]
  M2 --> F9["Kas masuk dan pengeluaran"]
  M2 --> F10["Pengingat iuran/tunggakan"]
  B --> M3["Administrasi Surat"]
  M3 --> F11["Pengajuan surat online"]
  M3 --> F12["Verifikasi dan persetujuan surat"]
  B --> M4["Layanan Warga"]
  M4 --> F13["Survei kepuasan warga"]
  B --> M5["Informasi & Komunikasi"]
  M5 --> F14["Pengumuman RT/RW"]
  M5 --> F15["Notifikasi aplikasi"]
  B --> M6["Sosial & Kegiatan"]
  M6 --> F16["Jadwal kegiatan/kerja bakti"]
  B --> M7["Keamanan & Lingkungan"]
  M7 --> F17["Laporan keluhan/kejadian"]
  M7 --> F18["Kontak darurat/direktori layanan"]
  B --> M8["Registrasi & Akses"]
  M8 --> F20["Verifikasi akun oleh Admin"]
  M8 --> F21["Manajemen peran dan hak akses"]
  B --> M9["Keamanan Akun"]
  M9 --> F22["Riwayat aktivitas/audit log"]
  M9 --> F23["Manajemen sesi/perangkat"]
  B --> M10["Manajemen Platform"]
  M10 --> F25["Ekspor dan backup data"]
```

### 5.6 Super Admin

**Isi Beranda:** Daftar organisasi, status cadangan data, ringkasan seluruh platform.

**Menu di sidebar:**

- **Dashboard & Laporan**: Dashboard statistik interaktif, Laporan PDF/Excel
- **Manajemen Data Warga**: Data warga & kepala keluarga, Mutasi dan riwayat warga
- **Keuangan RT/RW**: Kategori dan aturan iuran, Tagihan otomatis, Pembayaran QRIS/transfer/tunai, Verifikasi bukti pembayaran, Riwayat pembayaran & kuitansi, Kas masuk dan pengeluaran, Pengingat iuran/tunggakan
- **Administrasi Surat**: Pengajuan surat online, Verifikasi dan persetujuan surat
- **Layanan Warga**: Survei kepuasan warga
- **Informasi & Komunikasi**: Pengumuman RT/RW, Notifikasi aplikasi
- **Sosial & Kegiatan**: Jadwal kegiatan/kerja bakti
- **Keamanan & Lingkungan**: Laporan keluhan/kejadian, Kontak darurat/direktori layanan
- **Registrasi & Akses**: Verifikasi akun oleh Admin, Manajemen peran dan hak akses
- **Keamanan Akun**: Riwayat aktivitas/audit log, Manajemen sesi/perangkat
- **Manajemen Platform**: Multi-RT/RW, Ekspor dan backup data

```mermaid
flowchart LR
  B(["Beranda Super Admin"])
  B --> M0["Dashboard & Laporan"]
  M0 --> F0["Dashboard statistik interaktif"]
  M0 --> F1["Laporan PDF/Excel"]
  B --> M1["Manajemen Data Warga"]
  M1 --> F2["Data warga & kepala keluarga"]
  M1 --> F3["Mutasi dan riwayat warga"]
  B --> M2["Keuangan RT/RW"]
  M2 --> F4["Kategori dan aturan iuran"]
  M2 --> F5["Tagihan otomatis"]
  M2 --> F6["Pembayaran QRIS/transfer/tunai"]
  M2 --> F7["Verifikasi bukti pembayaran"]
  M2 --> F8["Riwayat pembayaran & kuitansi"]
  M2 --> F9["Kas masuk dan pengeluaran"]
  M2 --> F10["Pengingat iuran/tunggakan"]
  B --> M3["Administrasi Surat"]
  M3 --> F11["Pengajuan surat online"]
  M3 --> F12["Verifikasi dan persetujuan surat"]
  B --> M4["Layanan Warga"]
  M4 --> F13["Survei kepuasan warga"]
  B --> M5["Informasi & Komunikasi"]
  M5 --> F14["Pengumuman RT/RW"]
  M5 --> F15["Notifikasi aplikasi"]
  B --> M6["Sosial & Kegiatan"]
  M6 --> F16["Jadwal kegiatan/kerja bakti"]
  B --> M7["Keamanan & Lingkungan"]
  M7 --> F17["Laporan keluhan/kejadian"]
  M7 --> F18["Kontak darurat/direktori layanan"]
  B --> M8["Registrasi & Akses"]
  M8 --> F20["Verifikasi akun oleh Admin"]
  M8 --> F21["Manajemen peran dan hak akses"]
  B --> M9["Keamanan Akun"]
  M9 --> F22["Riwayat aktivitas/audit log"]
  M9 --> F23["Manajemen sesi/perangkat"]
  B --> M10["Manajemen Platform"]
  M10 --> F24["Multi-RT/RW"]
  M10 --> F25["Ekspor dan backup data"]
```

---

## 6. Cakupan Data dan Wilayah

Selain menu, peran juga menentukan **data wilayah mana** yang terlihat. Cakupan ini berasal dari tabel `penugasan_pengguna` (peran, organisasi, RW, dan RT) dan kolom `terbatas` pada `peran_izin_akses`.

| Peran | Data yang terlihat |
|---|---|
| Warga | Data keluarga dan dirinya sendiri |
| Bendahara | Data keuangan pada RT atau RW penugasannya |
| Pengurus | Data warga dan layanan pada RT atau RW penugasannya |
| Ketua RT/RW | Seluruh data pada RT atau RW yang dipimpinnya |
| Admin Perumahan | Seluruh data pada satu organisasi |
| Super Admin | Seluruh organisasi |

Satu pengguna bisa memiliki **lebih dari satu penugasan**, misalnya warga yang juga menjadi bendahara. Dalam kasus itu menu dan data mengikuti **gabungan** penugasannya.

---

## 7. Catatan

1. **Usulan awal:** pembagian akses di dokumen ini disusun dari deskripsi fitur dan ERD. Perlu disepakati tim sebelum dijadikan acuan Backend.
2. **Sinkron dengan database:** setelah disepakati, isi `izin_akses` dan `peran_izin_akses` pada `seed.sql` harus sama dengan matriks bagian 4.
3. **Desain tampilan saat ini:** gambar di `01-desain-modul-menu` dan `02-desain-fitur` memperlihatkan tampilan admin. Tampilan khusus peran lain, terutama **Warga**, belum dirancang.
4. **Batas Pengurus dan Ketua RT/RW:** perbedaan utamanya pada persetujuan surat dan akses lihat keuangan. Ini yang paling perlu didiskusikan.
5. **Registrasi warga:** satu-satunya fitur yang bisa dibuka tanpa login.
6. **Menu bersifat dinamis:** aplikasi menampilkan menu berdasarkan izin dari Backend, sehingga perubahan hak akses tidak perlu mengubah kode tampilan.
7. **Arti kode untuk Warga:** pada fitur *Verifikasi bukti pembayaran*, kode `K*` berarti warga hanya **mengunggah bukti** miliknya. Menerima atau menolak bukti adalah wewenang Bendahara dan Admin.
8. **Acuan:** bila ERD, peran, atau daftar fitur berubah, dokumen ini perlu diperbarui.
