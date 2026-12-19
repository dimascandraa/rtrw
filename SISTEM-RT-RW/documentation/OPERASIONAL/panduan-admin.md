# Panduan Admin Operasional

Panduan untuk admin RT/RW dan PIC teknis yang mengelola akun, data, layanan,
dan ketersediaan aplikasi. Lakukan pelatihan dan uji dengan data dummy sebelum
operasi warga sebenarnya.

## 1. Persiapan layanan

Sebelum pengguna masuk:

- Pastikan Backend PHP dan MySQL/MariaDB aktif, skema dan seluruh migrasi yang
  diwajibkan sudah diterapkan, dan `GET /api/v1/health` berhasil.
- Konfigurasikan HTTPS dengan sertifikat yang dipercaya perangkat. Jangan
  gunakan PHP development server, HTTP publik, atau firewall yang dimatikan
  untuk layanan produksi.
- Isi rahasia dan koneksi database hanya pada `backend/.env`; jangan kirim
  kata sandi, token, kunci backup, ataupun data pribadi lewat issue/chat/log.
- Untuk Mobile, cantumkan origin WebView Android yang tepat dalam
  `APP_CORS_ALLOWED_ORIGINS` (default Capacitor Android biasanya
  `https://localhost`). Jangan memakai wildcard. Untuk Web satu origin, biarkan
  CORS kosong bila memang tidak diperlukan.
- Siapkan akun admin personal, bukan akun bersama. Akun seed dan kata sandi
  contoh hanya untuk database pengembangan baru; ganti/nonaktifkan sebelum
  layanan produksi.
- Pastikan backup terenkripsi, kunci `BACKUP_ENCRYPTION_KEY` tersimpan aman di
  lokasi terpisah, dan ada PIC yang dapat melakukan pemulihan.

Rincian instalasi serta konfigurasi reset kata sandi dan backup ada di
[Panduan Backend](../../backend/README.md).

## 2. Perangkat dan koneksi

| Aplikasi | Cara akses | Catatan operasional |
|---|---|---|
| Web | Buka URL HTTPS layanan melalui browser | Cookie sesi HttpOnly; gunakan logout saat meninggalkan perangkat bersama. |
| Desktop | Jalankan Electron dengan URL Web HTTPS yang dipercaya | Electron memuat aplikasi Web; Backend tetap sumber data dan izin. |
| Android | Pasang build yang disetujui, buka **Koneksi aplikasi Mobile**, isi origin HTTPS backend | CORS backend harus memuat origin WebView Android; URL tersimpan pada perangkat. Token hanya di memori sehingga pengguna login kembali setelah aplikasi dimulai ulang. |

Mobile yang dibangun dari UI Web hanya mempunyai fitur yang sama dengan versi
Web. Tombol demo offline menampilkan data contoh dan tidak boleh dipakai untuk
memasukkan transaksi atau membuktikan koneksi backend.

## 3. Akun dan kewenangan

1. Minta warga mendaftar memakai nomor telepon yang cocok dengan data warga
   aktif. Pendaftaran belum dapat masuk sebelum disetujui.
2. Tinjau antrean registrasi hanya pada organisasi/wilayah yang menjadi tugas
   Anda. Cocokkan identitas dengan prosedur RT/RW yang berlaku sebelum
   menyetujui. Persetujuan menghasilkan akun berperan Warga, bukan pengurus.
3. Tetapkan atau ubah penugasan hanya jika Anda mempunyai izin yang sesuai.
   Jangan mengubah akun sendiri, membagikan akun, atau menaikkan hak akses demi
   kemudahan.
4. Saat petugas pindah tugas, cabut sesi perangkat yang tidak lagi dipakai dan
   minta PIC berwenang memperbarui penugasan/nonaktifkan akun sesuai kebijakan.
5. Untuk reset kata sandi, gunakan alur reset yang tersedia. Jangan meminta
   atau mencatat kata sandi lama pengguna.

Backend memeriksa peran, izin, organisasi, dan wilayah pada setiap permintaan.
Menu tersembunyi bukan pengganti pemeriksaan server. Daftar peran dan endpoint
ada di [Kontrak API](../API/README.md).

## 4. Prosedur kerja rutin

### Awal giliran kerja

- Buka halaman login Web dan periksa URL/sertifikat.
- Periksa `GET /api/v1/health`, status database, dan informasi gangguan dari PIC.
- Tinjau antrean pendaftaran, pembayaran, surat, mutasi, serta pengaduan yang
  menjadi tanggung jawab wilayah Anda.
- Catat gangguan pada [log monitoring awal](./monitoring-evaluasi-backlog.md);
  jangan menyalin data sensitif ke log.

### Pengelolaan data dan persetujuan

- Periksa organisasi/wilayah, pemohon, nominal, periode, dan status sebelum
  menyimpan perubahan.
- Proses surat, mutasi, dan pengaduan mengikuti tahap RT lalu RW; jangan
  menganggap status tertunda sebagai persetujuan.
- Sebelum verifikasi pembayaran, cocokkan nominal, bukti/referensi, tagihan,
  serta status transaksi. Jika hasil simpan tidak jelas, periksa daftar dan
  audit log sebelum mencoba lagi untuk mencegah duplikasi.
- Gunakan ekspor hanya untuk kebutuhan tugas dan izin Anda. Simpan file pada
  lokasi terkendali dan hapus sesuai kebijakan retensi organisasi.

### Akhir giliran kerja

- Keluar dari akun, terutama pada komputer bersama.
- Pastikan antrean kritis diteruskan ke petugas pengganti beserta nomor
  referensi internal yang tidak memuat NIK/nomor KK.
- Catat masalah, waktu kejadian, aplikasi, langkah yang gagal, dan PIC
  tindak lanjut.

## 5. Backup dan pemulihan

- Pantau status backup terjadwal dan kegagalannya setiap hari kerja. Jadwal
  hanya berjalan jika host menjalankan
  `backend/scripts/run-scheduled-backup.php` setiap menit.
- Backup penuh dienkripsi dan hanya dapat dibuka dengan kunci enkripsi yang
  sama. Jangan mengganti atau menghapus kunci untuk “memperbaiki” backup.
- Uji restore secara berkala pada lingkungan terpisah menggunakan salinan
  backup; jangan melakukan uji pemulihan pada database produksi.
- Pemulihan produksi hanya oleh Super Admin/PIC yang ditunjuk, setelah
  persetujuan pemilik data, pemeriksaan tanggal backup, backup pengaman, dan
  rencana penghentian layanan. Restore mengganti seluruh data aplikasi dan
  dapat mengakhiri sesi pengguna.

Ikuti prosedur serta batas izin yang dijelaskan dalam
[Panduan Backend](../../backend/README.md#ekspor-backup-terjadwal-dan-pemulihan).

## 6. Penanganan gangguan

1. Catat waktu, aplikasi/perangkat, layar atau endpoint, pesan error, dan
   langkah terakhir. Samarkan email/nomor telepon dan jangan mencatat
   kata sandi, token, NIK, nomor KK, atau isi dokumen warga.
2. Cek kesehatan API dan database. Untuk Mobile, cek alamat HTTPS tersimpan,
   sertifikat, origin CORS, dan koneksi jaringan.
3. Periksa apakah perubahan berhasil sebelum mengulangi permintaan tulis.
   Jangan menekan tombol pembayaran/penerbitan berulang kali.
4. Catat tingkat dampak dan teruskan ke PIC teknis. Beri tahu pengguna jika
   transaksi masih menunggu verifikasi.
5. Setelah perbaikan, uji ulang dengan akun dummy dan catat waktu pemulihan.

Prioritas insiden, target awal, dan formulir pencatatan ada di
[Monitoring dan Evaluasi](./monitoring-evaluasi-backlog.md).
