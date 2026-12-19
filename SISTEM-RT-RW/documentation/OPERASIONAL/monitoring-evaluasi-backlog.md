# Monitoring Awal, Evaluasi, dan Backlog

## Status monitoring

Dokumen ini menyiapkan monitoring awal; belum ada endpoint produksi, hosting,
akun operasional, atau data pemakaian yang diberikan untuk pemantauan langsung.
Karena itu **tidak ada nilai aktual atau hasil evaluasi yang diklaim**. PIC
layanan mengisi tanggal, sampel, dan hasil setelah pilot berjalan.

## 1. Rencana monitoring awal

Jalankan pilot terkontrol selama 7 hari kalender, lalu evaluasi pada hari ke-1,
ke-7, dan ke-14. Gunakan akun uji yang mewakili peran dan wilayah. Jika pilot
memakai data warga sebenarnya, terapkan persetujuan, minimisasi data, retensi,
dan kebijakan privasi organisasi.

### Pemeriksaan tiap giliran kerja

1. Periksa `GET /api/v1/health`, sertifikat HTTPS, dan ketersediaan database.
2. Lakukan smoke test login, beranda, daftar resource, dan logout pada Web,
   Desktop, serta Mobile. Untuk Mobile, uji URL backend dan allowlist CORS.
3. Tinjau error API/server, transaksi gagal/tertunda, antrean persetujuan, dan
   waktu respons. Gunakan identitas uji; jangan menaruh data pribadi atau token
   di laporan.
4. Verifikasi backup terjadwal sesuai jadwal aktif, ukuran/waktu file, dan
   status kegagalan. Uji restore hanya pada lingkungan terpisah.
5. Catat masalah pada tabel log di bawah, tetapkan severity, PIC, dan waktu
   tindak lanjut. Eskalasi insiden kritis segera.

### Indikator dan target pilot yang diusulkan

Target ini adalah ambang awal untuk disepakati pemilik layanan, bukan hasil
ukur atau SLA yang telah berjalan.

| Indikator | Cara ukur | Target awal | Hasil aktual |
|---|---|---:|---|
| Ketersediaan API | Pemeriksaan health berkala selama jam layanan | ≥ 99,5% per minggu | Belum diukur |
| Latensi API baca | Sampel request dashboard/resource, laporkan p95 | p95 ≤ 2 detik | Belum diukur |
| Latensi API tulis | Sampel request tulis dummy yang berhasil, laporkan p95 | p95 ≤ 3 detik | Belum diukur |
| Error server | Respons 5xx ÷ seluruh request; laporkan jumlah sampel | ≤ 1% bila sampel memadai | Belum diukur |
| Login valid | Login berhasil ÷ percobaan valid akun uji | ≥ 95% | Belum diukur |
| Smoke test lintas aplikasi | Skenario kritis yang lulus ÷ skenario kritis diuji | 100%; tanpa insiden Sev-1/Sev-2 terbuka | Belum diukur |
| Backup terjadwal | Backup sukses ÷ backup yang jatuh tempo | 100% | Belum diukur |
| Pemulihan | Restore sampel ke lingkungan terpisah dan cocokkan pemeriksaan dasar | Lulus sebelum go-live | Belum diuji |

Untuk permintaan latency, catat minimal 30 sampel per kelas sebelum
membandingkan p95. Bila log belum memiliki latency/status request, ukur dengan
skrip pemantauan internal atau tambahkan observability sebelum menyatakan
indikator terpenuhi. Jangan mengirim log berisi body request, bearer token,
cookie, NIK, atau nomor KK.

### Severity dan eskalasi

| Level | Contoh dampak | Tindakan awal |
|---|---|---|
| Sev-1 / Kritis | Kebocoran/akses data lintas wilayah, data rusak, semua layanan utama mati, pembayaran ganda massal | Hentikan operasi terdampak, amankan log tanpa rahasia, hubungi PIC teknis dan pemilik layanan segera. |
| Sev-2 / Tinggi | Login atau proses inti gagal pada sebagian besar pengguna; backup gagal tanpa salinan layak | Eskalasi pada giliran kerja yang sama, umumkan workaround yang disetujui. |
| Sev-3 / Sedang | Modul/fitur tertentu bermasalah dengan workaround aman | Catat, tugaskan PIC, target evaluasi harian. |
| Sev-4 / Rendah | Perbaikan teks/tampilan atau ide peningkatan | Masukkan backlog dan prioritaskan pada evaluasi. |

### Log monitoring

| Waktu + zona | Platform/versi | Pemeriksaan/sampel | Hasil/ukuran | Severity/ID | PIC | Status/tindak lanjut |
|---|---|---|---|---|---|---|
| | | | | | | |
| | | | | | | |
| | | | | | | |

Untuk setiap insiden, simpan bukti yang disamarkan, waktu mulai/selesai, jumlah
pengguna terdampak, workaround, akar masalah bila diketahui, dan tindakan
pencegahan. Jangan isi tabel dengan nama warga atau nomor identitas.

## 2. Evaluasi hari ke-1, ke-7, dan ke-14

- **Hari ke-1:** verifikasi setup, sertifikat, akses per role, Mobile/CORS,
  alur kritis dan backup pertama. Hentikan pilot jika ada Sev-1/Sev-2 yang
  belum terkendali.
- **Hari ke-7:** hitung indikator dari sampel; bahas kegagalan alur,
  pertanyaan admin, perangkat/jaringan yang gagal, dan beban dukungan.
- **Hari ke-14:** putuskan lanjut, perpanjang pilot, batasi modul, atau
  rollback; setujui backlog dan pemilik tiap item.

Catat keputusan, bukti tanpa data pribadi, peserta evaluasi, dan tanggal review
berikutnya. Jangan menandai target sebagai lulus bila volume sampel tidak
memadai atau belum ada instrumentasi.

## 3. Backlog versi berikutnya (usulan)

Prioritas dan urutan akhir perlu dikonfirmasi pemilik produk berdasarkan
hasil pilot. P0 berarti prasyarat operasi aman; P1 peningkatan penting; P2
peningkatan lanjutan.

| ID | Prioritas | Item | Kriteria selesai |
|---|---|---|---|
| NEXT-01 | P0 | Evaluasi token Mobile di secure storage native | Token dipersistenkan hanya melalui storage terlindungi OS; uji logout, revoke, expiry, reinstall, dan perangkat bersama; tidak ada token di localStorage/log. |
| NEXT-02 | P0 | Uji regresi lintas Web, Electron, dan Android | Smoke test otomatis untuk login/logout, 401/403, resource sesuai wilayah, pembuatan/perubahan transaksi dummy, serta penanganan jaringan gagal; hasil terpublikasi per build. |
| NEXT-03 | P0 | Observability layanan | Metrik uptime, latency p95, jumlah 4xx/5xx, dan status backup dapat ditinjau tanpa mencatat rahasia/data sensitif; alert memiliki PIC dan runbook. |
| NEXT-04 | P1 | UX Mobile khusus perangkat kecil | Uji navigasi, tabel, formulir, keyboard, orientasi, aksesibilitas, dan pesan offline pada ukuran perangkat nyata; dokumentasikan perangkat/OS uji. |
| NEXT-05 | P1 | Rilis Android produksi | Konfigurasi signing dikelola di secret store, artefak release ditandatangani, versi dan checksum dicatat, serta prosedur rollback/pembaruan diuji. |
| NEXT-06 | P1 | Prosedur pemulihan dan latihan insiden | Latihan restore dan simulasi kehilangan koneksi/kompromi akun dilakukan di staging; ukur RTO/RPO dan simpan hasil tanpa data pribadi. |
| NEXT-07 | P2 | Notifikasi push Mobile | Persyaratan, persetujuan pengguna, provider, keamanan token perangkat, dan mekanisme opt-out disepakati; tidak mengirim data sensitif pada layar kunci. |
| NEXT-08 | P2 | Penggunaan jaringan terbatas | Tentukan fitur offline yang aman, konflik sinkronisasi, enkripsi lokal, penghapusan data, dan batas data cache sebelum implementasi. |

### Form prioritas backlog

Pada evaluasi, untuk setiap item tambahkan **pemilik**, **perkiraan**, **risiko**,
**dependensi**, dan **release target**. Item keamanan/kehilangan data tidak
boleh diturunkan prioritasnya hanya karena estimasi pekerjaan lebih besar.
