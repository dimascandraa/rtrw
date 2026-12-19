# Pelatihan dan Serah Terima

Dokumen kerja untuk pelatihan admin/pengurus dan penerimaan operasional.
Isi nama PIC, tanggal, versi build, dan hasil praktik pada saat kegiatan.

## 1. Sasaran dan hasil belajar

Peserta diharapkan dapat:

- Masuk, keluar, dan mengenali perbedaan data nyata dengan demo offline.
- Menjelaskan bahwa Web, Desktop Electron, dan Mobile Android memakai satu
  Backend REST API dan satu sumber data.
- Memproses pendaftaran, surat, pembayaran, mutasi, dan pengaduan sesuai
  wilayah serta tahapan persetujuan.
- Mengetahui cara melaporkan gangguan dan menghindari pengiriman ganda.
- Menjaga data warga, perangkat, akun, backup, dan rahasia akses.

## 2. Persiapan fasilitator

- [ ] Siapkan lingkungan uji terpisah dengan data dummy; jangan berlatih pada
  data produksi.
- [ ] Pastikan API health check, akun peserta, email/WhatsApp reset (bila
  diaktifkan), dan akses Web tersedia.
- [ ] Siapkan build Desktop dan Mobile yang akan diserahterimakan serta daftar
  URL HTTPS yang benar.
- [ ] Pastikan origin Mobile telah masuk allowlist CORS dan sertifikat dipercaya
  perangkat.
- [ ] Cetak/sediakan [Panduan Admin](./panduan-admin.md), kontrak API, checklist
  ini, dan formulir monitoring.
- [ ] Tetapkan fasilitator, PIC teknis, dan petugas yang menyetujui transaksi.

## 3. Agenda pelatihan (3 jam)

| Durasi | Materi dan praktik | Bukti selesai |
|---:|---|---|
| 15 menit | Tujuan sistem, batas demo, arsitektur Web/Desktop/Mobile/API/database | Peserta dapat menyebut sumber data tunggal dan kanal pelaporan. |
| 25 menit | Login, logout, reset kata sandi, hak akses, keamanan perangkat | Setiap peserta berhasil masuk dengan akun uji dan keluar. |
| 35 menit | Data warga/keluarga dan registrasi warga | Peserta meninjau satu data dummy; tidak menggunakan data pribadi nyata. |
| 35 menit | Alur pengajuan dan persetujuan surat/mutasi/pengaduan | Peserta menyelesaikan tahap RT dan RW sesuai role uji. |
| 35 menit | Iuran, tagihan, verifikasi pembayaran, kas, laporan | Peserta memverifikasi transaksi dummy dan memastikan tidak ada duplikasi. |
| 20 menit | Pengumuman, kegiatan, notifikasi, survei | Peserta mengakses modul yang diizinkan. |
| 15 menit | Backup, gangguan, privasi, eskalasi, tanya jawab | Peserta tahu PIC dan informasi yang tidak boleh dikirim dalam tiket. |

Jika pelatihan perlu dipadatkan, jangan menghapus praktik hak akses, verifikasi
transaksi, pemulihan gangguan, dan keamanan data.

## 4. Uji penerimaan peserta

Jalankan dengan akun dummy dan catat **Lulus / Gagal / Tidak diuji**:

| No. | Skenario | Hasil |
|---:|---|---|
| 1 | Login dan logout di Web; setelah logout halaman terlindungi meminta login | |
| 2 | Login, buka daftar sesuai izin, dan logout di Desktop Electron | |
| 3 | Atur URL backend HTTPS, login Mobile, dan muat data API | |
| 4 | Tutup/buka kembali Mobile; pengguna diminta login lagi (token tidak persisten) | |
| 5 | Pengguna tanpa izin ditolak backend, bukan hanya kehilangan menu | |
| 6 | Registrasi menunggu persetujuan dan disetujui hanya sebagai Warga | |
| 7 | Proses persetujuan surat atau mutasi pada tahap RT lalu RW | |
| 8 | Verifikasi pembayaran dummy sekali; hasil dan riwayat tampil benar | |
| 9 | Laporkan gangguan menggunakan template tanpa kata sandi/token/data sensitif | |
| 10 | Admin dapat menjelaskan backup, restore aman, dan PIC eskalasi | |

Kriteria penerimaan awal: skenario kritis 1, 3, 5, 7, dan 8 harus lulus.
Kegagalan kritis dicatat sebagai blocker; jangan lanjutkan peluncuran warga
sebelum pemilik layanan menerima dan menyetujui rencana mitigasi.

## 5. Formulir serah terima

### Identitas penerimaan

| Isian | Nilai |
|---|---|
| Organisasi/lingkungan | |
| Tanggal dan versi/build aplikasi | |
| URL Web/Backend produksi | |
| PIC Admin | |
| PIC teknis/hosting | |
| PIC database/backup | |
| Kontak eskalasi di luar jam kerja | |

### Checklist artefak dan akses

- [ ] Source repository dan branch rilis diketahui penerima.
- [ ] Panduan Web/Mobile/Desktop dan REST API dapat dibuka.
- [ ] Konfigurasi nonrahasia, prosedur rotasi rahasia, dan lokasi `.env` dijelaskan.
- [ ] Kredensial diserahkan lewat kanal rahasia yang disetujui; tidak dicantumkan
  pada dokumen ini.
- [ ] Kunci backup terenkripsi disimpan terpisah dan pemegang kunci ditunjuk.
- [ ] Kebijakan backup, retensi, uji restore, dan dampak restore disepakati.
- [ ] Origin CORS Mobile, sertifikat HTTPS, dan prosedur pembaruan aplikasi
  diverifikasi.
- [ ] Daftar isu terbuka, risiko, workaround, pemilik, dan tanggal target
  diserahkan.
- [ ] Pemilik keputusan rilis serta prosedur rollback ditetapkan.

### Keputusan

- Status: **Diterima / Diterima dengan tindak lanjut / Belum diterima**
- Syarat/tindak lanjut:
- Tanggal peninjauan:
- PIC dan tanda persetujuan penerima:
- PIC dan tanda persetujuan penyerah:

Jangan isi formulir dengan kata sandi, token, kunci enkripsi, NIK, nomor KK,
atau salinan data warga.
