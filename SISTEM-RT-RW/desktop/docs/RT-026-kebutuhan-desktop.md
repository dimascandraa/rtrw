# RT-026: Penentuan Kebutuhan Desktop

| | |
|---|---|
| **Proyek** | Sistem Informasi RT/RW |
| **Tugas** | RT-026: Tentukan kebutuhan desktop (aplikasi admin / cukup web responsif) |
| **PIC** | Taufiq (Leader), Fachry, Umam |
| **Deadline** | 26 November 2026 |
| **Status** | Implementasi Electron; validasi operasional masih berjalan |

> **Keputusan terbaru (5 Desember 2026):** implementasi desktop menggunakan Electron dan memuat aplikasi Web yang sama. Rancangan Java Swing di bawah tidak lagi menjadi keputusan implementasi; bagian yang masih relevan dipertahankan sebagai kebutuhan produk.

## 1. Keputusan

**Desktop dibuat sebagai aplikasi Electron yang menampilkan aplikasi Web RT/RW di jendela tersendiri.**

Desktop dan Web menggunakan UI, autentikasi, alur, dan REST API yang sama. Tidak ada UI atau aturan bisnis kedua yang perlu dipelihara. Secara bawaan desktop membuka `https://rtrw-5fjj.netlify.app/`; URL lain dapat ditentukan melalui argumen `--url` atau variabel lingkungan `RTRW_WEB_URL`. Untuk pengembangan lokal, gunakan `http://127.0.0.1:8000/`.

Server Web dan backend harus dapat dijangkau oleh desktop. HTTP hanya diizinkan untuk loopback saat pengembangan; server jarak jauh harus memakai HTTPS dengan sertifikat tepercaya. Backend tetap menjadi satu-satunya pihak yang mengakses MySQL dan menegakkan izin.

## 2. Mengapa aplikasi desktop

| Pertimbangan | Penjelasan |
|---|---|
| Kebutuhan platform | Arsitektur tim menyediakan aplikasi Web, Mobile, dan Desktop |
| Kebutuhan pengguna | Warga dan pengurus dapat memakai alur Web yang tersedia melalui jendela aplikasi desktop |
| Nilai tambah desktop | Aplikasi berjalan di jendela tersendiri dan dapat didistribusikan sebagai installer Windows |
| Konsistensi | Desktop langsung memuat Web yang sama; pembaruan UI dan alur Web tidak diduplikasi di aplikasi desktop |

## 3. Pengguna dan peran

Peran menurut Daftar Fitur F-003: Super Admin, Admin Perumahan, Ketua RT/RW, Bendahara, Pengurus, Warga.

| Peran | Memakai desktop? | Keterangan |
|---|---|---|
| Bendahara | Ya, sesuai izin API | Tagihan, pembayaran baca-saja, kas, ringkasan |
| Ketua RT/RW, Pengurus | Ya, sesuai izin API | Data warga, pengumuman, dan persetujuan surat/akun bila berhak |
| Admin Perumahan, Super Admin | Ya | Pengelolaan data dan platform |
| Warga | Ya, terbatas | Pengajuan dan status surat, data milik sendiri, dan fitur lain hanya bila backend memberi izin |

## 4. Cakupan fitur desktop

Dipetakan dari Daftar Fitur (F-001 sampai F-027). Electron menampilkan versi Web pada URL yang dipilih, sehingga tabel ini merangkum fitur Web yang tersedia di desktop, bukan implementasi terpisah.

| Fitur | Status | Catatan |
|---|---|---|
| Login, sesi | Selesai | `/api/v1/auth/*`, Bearer token dan cookie; menu mengikuti izin |
| Dashboard statistik (F-015) | Selesai (ringkas) | Ringkasan dari `GET /api/v1/dashboard/summary` |
| Data warga dan KK (F-004) | Selesai sesuai izin | Tambah/ubah keluarga dan warga; arsipkan bila tidak memiliki data terkait |
| Tagihan (F-009) | Selesai sesuai izin | Tambah/ubah dan batalkan tagihan; tagihan dengan riwayat pembayaran dilindungi |
| Pembayaran (F-010, F-011) | Selesai sesuai izin | Pengurus berwenang dapat menyetujui/menolak pembayaran |
| Pengumuman (F-017) | Selesai sesuai izin | Tambah/ubah/arsipkan; cakupan publikasi mengikuti wilayah dan izin |
| Kegiatan | Selesai sesuai izin | Tambah/ubah/arsipkan kegiatan pada organisasi/wilayah yang diizinkan |
| Laporan (F-016) | Selesai | Ekspor XLSX dan cetak melalui dialog sistem; PDF tersedia bila OS menyediakan printer PDF |
| Tema terang/gelap (F-027) | Selesai | |
| Mutasi, kategori iuran, kas, survei, pengaduan, kontak darurat, pengguna, wilayah, pengaturan, audit log, backup | Baca-saja | Daftar hanya ditampilkan jika izin resource tersedia |
| Verifikasi akun (F-002) | Selesai | Pengurus yang berhak dapat meninjau dan menyetujui pendaftaran |
| Pengajuan surat (F-006) | Selesai | Warga dengan izin dan profil aktif dapat mengajukan surat |
| Verifikasi surat (F-007) | Selesai | Pengurus dengan izin dapat menyetujui/menolak pengajuan |
| CRUD, verifikasi pembayaran, publikasi/pengubahan data, dan laporan PDF/XLSX | Selesai | Endpoint operasi backend dan aksi desktop tersedia dengan pemeriksaan izin server |

Perubahan fitur dan tampilan dilakukan pada aplikasi Web; desktop akan menampilkannya saat Web yang sama dimuat.

## 5. Validasi dan dependensi

1. Server Web dan backend harus aktif serta dapat dijangkau. Untuk rilis jarak jauh, gunakan HTTPS dengan sertifikat tepercaya (RT-033).
2. Web yang dimuat menggunakan Chromium; permintaan API mengikuti aturan browser. Pertahankan API pada origin yang sama atau konfigurasi CORS dengan benar bila backend memakai origin terpisah.
3. Uji login dan izin tiap peran terhadap backend aktif; backend tetap menjadi sumber kebenaran untuk akses data dan operasi.

## 6. Mengenai RT-027

RT-027 mencakup wrapper Electron dan konfigurasi build installer Windows. Installer memuat Web dari URL yang dikonfigurasi; server Web/backend tetap harus berjalan dan dapat dijangkau.

## 7. Kriteria selesai

- [x] Keputusan implementasi menggunakan Electron yang memuat aplikasi Web yang sama
- [x] URL Web dapat dikonfigurasi; koneksi jarak jauh diwajibkan memakai HTTPS
- [x] Installer Windows dibangun melalui Electron Builder
- [ ] Installer diuji pada minimal dua komputer Windows
- [ ] Login dan alur utama diverifikasi terhadap backend aktif untuk setiap peran
- [ ] Dokumentasi teknis dan panduan pemakaian ditinjau ulang

## 8. Pembagian kerja (usulan)

| Pekerjaan | Penanggung jawab |
|---|---|
| Klien API, login dan sesi, integrasi backend, paket aplikasi | Taufiq |
| Halaman baru dan form sesuai desain, tema | Fachry |
| Pengujian, dokumentasi teknis, bantuan integrasi | Umam |
