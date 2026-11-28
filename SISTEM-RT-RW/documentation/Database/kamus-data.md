# Dokumentasi Database Sistem Informasi RT/RW

## 1. Gambaran Umum

Database **Sistem Informasi RT/RW** dirancang untuk mendukung pengelolaan administrasi lingkungan, mulai dari data organisasi, RW/RT, akun dan hak akses, keluarga dan warga, iuran, pembayaran, kas, surat-menyurat, pengumuman, kegiatan, hingga pengaduan warga.

Skema pada dokumentasi ini mengikuti file `schema.dbml` yang digunakan untuk membuat Entity Relationship Diagram (ERD) di [dbdiagram.io](https://dbdiagram.io/). Nama tabel dan kolom menggunakan bahasa Indonesia agar konsisten dengan rancangan SQL.

> **Status:** rancangan struktur database. Implementasi dan perubahan skema perlu disepakati bersama tim sebelum diterapkan pada aplikasi.

## 2. Entity Relationship Diagram (ERD)

Simpan hasil ekspor diagram dari dbdiagram.io dengan nama `erd.png` di folder yang sama. Gambar akan tampil otomatis pada bagian ini di GitHub.

![ERD Sistem Informasi RT/RW](erd.png)

Jika gambar belum tersedia, buka file [`schema.dbml`](schema.dbml) dan impor atau salin isinya ke dbdiagram.io untuk melihat diagram.

## 3. Struktur File

| File | Keterangan |
|---|---|
| `README.md` | Dokumentasi database dan penjelasan modul |
| `schema.dbml` | Sumber diagram database untuk dbdiagram.io |
| `erd.png` | Gambar ERD hasil ekspor dbdiagram.io (tambahkan setelah diekspor) |
| `schema.sql` | Struktur database MySQL (tambahkan jika file SQL final disimpan di folder ini) |

## 4. Daftar Modul dan Tabel

Skema DBML saat ini memuat **41 tabel** yang dikelompokkan berdasarkan fungsi berikut.

### 4.1 Wilayah, akun, peran, dan hak akses

| Tabel | Fungsi |
|---|---|
| `organisasi` | Data induk organisasi atau lingkungan |
| `rw` | Data Rukun Warga dalam organisasi |
| `rt` | Data Rukun Tetangga di bawah RW |
| `peran` | Master peran pengguna |
| `izin_akses` | Daftar izin akses berdasarkan modul dan aksi |
| `peran_izin_akses` | Penghubung peran dengan izin akses |
| `pengguna` | Akun pengguna aplikasi |
| `penugasan_pengguna` | Penempatan pengguna pada peran dan wilayah tertentu |
| `kode_verifikasi` | Kode OTP untuk registrasi, reset kata sandi, atau login |
| `sesi_pengguna` | Informasi sesi/perangkat dan token pengguna |

### 4.2 Berkas dan data kependudukan

| Tabel | Fungsi |
|---|---|
| `berkas` | Metadata berkas dan lokasi penyimpanan lampiran |
| `keluarga` | Data keluarga atau rumah tangga |
| `warga` | Data individu warga dalam keluarga |
| `mutasi_warga` | Riwayat pindah masuk, pindah keluar, lahir, meninggal, atau perubahan status |

### 4.3 Iuran dan keuangan

| Tabel | Fungsi |
|---|---|
| `kategori_iuran` | Master kategori iuran |
| `aturan_iuran` | Aturan nominal, wilayah, jenis hunian, dan siklus iuran |
| `periode_tagihan` | Periode penerbitan tagihan |
| `tagihan` | Tagihan yang dibebankan kepada keluarga |
| `rincian_tagihan` | Rincian kategori dan nominal dalam tagihan |
| `pembayaran` | Catatan pembayaran tagihan |
| `bukti_pembayaran` | Bukti transfer atau pembayaran yang diunggah |
| `kuitansi` | Kuitansi pembayaran |
| `kategori_pengeluaran` | Kategori pengeluaran kas |
| `transaksi_kas` | Catatan kas masuk dan kas keluar |

### 4.4 Pengumuman dan notifikasi

| Tabel | Fungsi |
|---|---|
| `pengumuman` | Informasi atau pengumuman untuk warga |
| `target_pengumuman` | Sasaran pengumuman berdasarkan RW atau RT |
| `notifikasi` | Notifikasi yang diterima pengguna di aplikasi |
| `log_notifikasi` | Riwayat pengiriman notifikasi melalui kanal tertentu |

### 4.5 Administrasi surat

| Tabel | Fungsi |
|---|---|
| `jenis_surat` | Master jenis surat dan templat |
| `pengajuan_surat` | Pengajuan surat oleh warga |
| `persetujuan_surat` | Riwayat keputusan persetujuan surat, termasuk persetujuan bertahap |

### 4.6 Kegiatan warga

| Tabel | Fungsi |
|---|---|
| `kegiatan` | Agenda atau kegiatan tingkat RT/RW |
| `kehadiran_kegiatan` | RSVP atau catatan kehadiran warga pada kegiatan |

### 4.7 Pengaduan dan kontak darurat

| Tabel | Fungsi |
|---|---|
| `pengaduan` | Laporan atau pengaduan dari warga |
| `tanggapan_pengaduan` | Tanggapan dan riwayat tindak lanjut pengaduan |
| `kontak_darurat` | Daftar kontak pengurus dan layanan darurat |

### 4.8 Survei

| Tabel | Fungsi |
|---|---|
| `survei` | Data survei yang dibuat untuk warga |
| `jawaban_survei` | Penilaian dan komentar dari warga |

### 4.9 Pengelolaan sistem

| Tabel | Fungsi |
|---|---|
| `log_audit` | Jejak aktivitas penting dan perubahan data |
| `pengaturan` | Pengaturan aplikasi pada tingkat organisasi |
| `cadangan_data` | Riwayat proses pencadangan database atau data organisasi |
| `jadwal_cadangan` | Jadwal global backup harian atau mingguan yang dijalankan oleh cron server |

## 5. Aturan dan Konvensi Database

1. **Primary key:** setiap tabel menggunakan kolom `id` sebagai primary key bertipe `BIGINT` dengan penambahan otomatis pada rancangan SQL asal.
2. **Foreign key:** hubungan antarentitas menggunakan kolom berawalan `id_`, misalnya `id_organisasi`, `id_rt`, dan `id_warga`.
3. **Penamaan:** nama tabel dan kolom menggunakan bahasa Indonesia dengan format huruf kecil dan garis bawah (*snake_case*).
4. **Nilai uang:** nominal menggunakan tipe `DECIMAL(15,2)` agar nilai keuangan tidak bergantung pada presisi pecahan floating-point.
5. **Waktu dan tanggal:** `DATE` digunakan untuk tanggal tanpa jam, sedangkan `DATETIME` digunakan untuk waktu kejadian atau pencatatan.
6. **Nilai pilihan:** beberapa kolom pada SQL asal menggunakan `ENUM`. Pada DBML, tipe tersebut direpresentasikan sebagai `varchar(50)` dan daftar pilihan dicantumkan dalam catatan kolom.
7. **Nilai `NULL`:** kolom yang boleh kosong dapat memiliki arti khusus. Contohnya, `id_organisasi` yang kosong pada `penugasan_pengguna` diperuntukkan bagi Super Admin lintas organisasi, sesuai catatan skema.
8. **Indeks unik:** kombinasi kolom tertentu diberi batasan unik untuk mencegah data ganda, misalnya nomor RW dalam organisasi dan nomor RT dalam RW.

## 6. Relasi dan Alur Data Utama

- **Wilayah:** `organisasi` memiliki banyak `rw`, dan setiap `rw` memiliki banyak `rt`.
- **Akun dan hak akses:** `pengguna` memperoleh peran melalui `penugasan_pengguna`. Hak akses suatu peran dihubungkan melalui `peran_izin_akses` ke `izin_akses`.
- **Kependudukan:** `keluarga` berada pada suatu RT dan memiliki data `warga`. Riwayat perubahan status warga dicatat di `mutasi_warga`.
- **Iuran:** `kategori_iuran` dan `aturan_iuran` digunakan dalam penyusunan `tagihan` pada `periode_tagihan`. Rincian tagihan disimpan di `rincian_tagihan`.
- **Pembayaran:** satu tagihan dapat memiliki catatan pembayaran. Bukti pembayaran disimpan melalui `bukti_pembayaran`, sedangkan kuitansi dicatat di `kuitansi`.
- **Keuangan:** transaksi kas dicatat pada `transaksi_kas`, dengan kategori pengeluaran pada `kategori_pengeluaran`.
- **Surat:** warga mengajukan surat melalui `pengajuan_surat`; keputusan setiap tahap dicatat di `persetujuan_surat`.
- **Kegiatan:** daftar kegiatan disimpan di `kegiatan`, sedangkan RSVP/kehadiran dicatat di `kehadiran_kegiatan`.
- **Pengaduan:** laporan warga disimpan di `pengaduan`, dan tindak lanjutnya disimpan di `tanggapan_pengaduan`.

## 7. Catatan Keamanan dan Privasi

Database menyimpan atau merujuk data pribadi warga. Penerapan aplikasi harus memperhatikan hal berikut:

- Jangan mengunggah data warga asli, NIK, nomor KK, nomor telepon, kata sandi, token, atau berkas pribadi ke repository GitHub.
- Kata sandi harus disimpan dalam bentuk hash yang aman, bukan teks biasa. Kolom `hash_kata_sandi` pada rancangan ditujukan untuk hasil `password_hash()` PHP.
- Kode OTP dan token sesi disimpan dalam bentuk hash sesuai catatan pada skema; jangan menyimpan kode/token asli jika tidak diperlukan.
- Batasi akses NIK, nomor KK, bukti pembayaran, dokumen surat, dan pengaduan berdasarkan peran serta wilayah pengguna.
- Berkas pribadi sebaiknya disimpan pada penyimpanan privat. Database menyimpan metadata dan lokasi berkas, bukan menjadikan folder publik sebagai tempat penyimpanan dokumen sensitif.
- Gunakan data dummy saat pengembangan, pengujian, dan demonstrasi.
- Terapkan pencadangan berkala dan uji proses pemulihan (*restore*).

## 8. Cara Membuka dan Mengubah ERD

1. Buka [dbdiagram.io](https://dbdiagram.io/).
2. Buat diagram baru.
3. Buka file `schema.dbml` dari repository ini.
4. Salin seluruh isinya, lalu tempelkan ke editor dbdiagram.io.
5. Lakukan perubahan struktur pada DBML setelah disepakati tim.
6. Ekspor diagram menjadi PNG dan simpan sebagai `erd.png` di folder `database/`.
7. Jika struktur database berubah, perbarui dokumentasi dan file SQL yang digunakan backend.

## 9. Alur Perubahan Skema

Agar struktur database tetap konsisten untuk Web, Android, Desktop, dan Backend:

1. Diskusikan perubahan tabel, kolom, tipe data, dan relasi dengan tim terkait.
2. Perbarui `schema.dbml` sebagai dokumentasi rancangan ERD.
3. Perbarui `schema.sql` atau berkas migrasi database sesuai implementasi yang disepakati.
4. Uji perubahan pada database pengembangan sebelum digabungkan.
5. Perbarui gambar `erd.png` dan dokumentasi ini jika perubahan memengaruhi diagram atau penjelasan.
6. Ajukan perubahan melalui Pull Request ke branch integrasi proyek.

> **Penting:** `schema.dbml` adalah representasi diagram, bukan pengganti skrip SQL untuk membangun database MySQL. Pastikan DBML dan SQL tetap selaras.

---

Dokumentasi ini mengikuti struktur pada `schema.dbml`. Detail implementasi seperti aturan validasi aplikasi, transaksi bisnis, dan kebijakan akses harus diterapkan serta diuji pada backend.

---

<!-- Bagian berikut digabung dari dokumen Kamus Data ERD yang diberikan. -->

### 10. Kamus Data (Detail Tabel dan Kolom)
> Dihasilkan otomatis dari `database/schema.sql`. Jika skema berubah, perbarui dokumen ini (dan catat perubahan di `database/migrations/`).

Keterangan kolom **Kunci**: `PK` primary key, `FK` foreign key (ke tabel yang disebut), `UK` unique tunggal, `UK gabungan` kolom ini bersama kolom lain harus unik (lihat definisi di `schema.sql`).

### Daftar tabel

| No | Tabel | Fungsi |
|---|---|---|
| 1 | [`aturan_iuran`](#aturan_iuran) | Aturan nominal/periode iuran; tarif bisa beda per RT dan jenis hunian |
| 2 | [`berkas`](#berkas) | Metadata file/lampiran; isi file TIDAK disimpan di database |
| 3 | [`bukti_pembayaran`](#bukti_pembayaran) | Bukti transfer; akses hanya pihak berwenang |
| 4 | [`cadangan_data`](#cadangan_data) | Riwayat pencadangan (F-026). Simpan file backup di luar repository |
| 5 | [`izin_akses`](#izin_akses) | Master hak akses rinci per modul/aksi |
| 6 | [`jawaban_survei`](#jawaban_survei) | Jawaban survei; satu jawaban per warga. Bila survei anonim, API tidak boleh menampilkan id_warga |
| 7 | [`jenis_surat`](#jenis_surat) | Master jenis surat dan templatnya |
| 8 | [`kategori_iuran`](#kategori_iuran) | Master kategori iuran (kebersihan, keamanan, sosial, ...) |
| 9 | [`kategori_pengeluaran`](#kategori_pengeluaran) | Kategori pengeluaran kas |
| 10 | [`kegiatan`](#kegiatan) | Agenda kegiatan warga (F-019) |
| 11 | [`kehadiran_kegiatan`](#kehadiran_kegiatan) | RSVP/absensi kegiatan (opsional) |
| 12 | [`keluarga`](#keluarga) | Data keluarga/rumah tangga. No. KK sensitif, batasi akses |
| 13 | [`kode_verifikasi`](#kode_verifikasi) | Kode OTP registrasi/reset sandi (F-001); tabel tambahan di luar 40 tabel awal |
| 14 | [`kontak_darurat`](#kontak_darurat) | Direktori kontak darurat dan layanan (F-021) |
| 15 | [`kuitansi`](#kuitansi) | Kuitansi digital; terbit setelah pembayaran terverifikasi |
| 16 | [`log_audit`](#log_audit) | Jejak aktivitas penting (F-023). Hanya INSERT; jangan di-UPDATE/DELETE oleh aplikasi |
| 17 | [`log_notifikasi`](#log_notifikasi) | Log pengiriman notifikasi per kanal |
| 18 | [`mutasi_warga`](#mutasi_warga) | Riwayat mutasi warga (F-005) |
| 19 | [`notifikasi`](#notifikasi) | Notifikasi aplikasi (F-018) dan pengingat iuran (F-014) |
| 20 | [`organisasi`](#organisasi) | Induk lingkungan/perumahan (multi-organisasi) |
| 21 | [`pembayaran`](#pembayaran) | Pembayaran tagihan; satu tagihan bisa punya banyak pembayaran/cicilan |
| 22 | [`pengaduan`](#pengaduan) | Laporan keluhan/kejadian (F-020) |
| 23 | [`pengajuan_surat`](#pengajuan_surat) | Pengajuan surat online (F-006) |
| 24 | [`pengaturan`](#pengaturan) | Konfigurasi per lingkungan: identitas, format nomor surat/kuitansi, preferensi |
| 25 | [`pengguna`](#pengguna) | Akun seluruh pengguna |
| 26 | [`pengumuman`](#pengumuman) | Pengumuman RT/RW |
| 27 | [`penugasan_pengguna`](#penugasan_pengguna) | Penempatan akun ke peran dan wilayah; satu pengguna bisa punya banyak penugasan |
| 28 | [`peran`](#peran) | Master peran pengguna |
| 29 | [`peran_izin_akses`](#peran_izin_akses) | Relasi peran dan izin akses |
| 30 | [`periode_tagihan`](#periode_tagihan) | Periode penagihan; UNIQUE mencegah periode ganda |
| 31 | [`persetujuan_surat`](#persetujuan_surat) | Riwayat persetujuan surat (F-007) |
| 32 | [`rincian_tagihan`](#rincian_tagihan) | Komponen tagihan; satu tagihan bisa berisi beberapa kategori iuran |
| 33 | [`rt`](#rt) | Data RT; berada di bawah RW |
| 34 | [`rw`](#rw) | Data RW; satu organisasi punya beberapa RW |
| 35 | [`sesi_pengguna`](#sesi_pengguna) | Sesi/perangkat aktif pengguna (F-024) |
| 36 | [`survei`](#survei) | Survei kepuasan warga (F-022) |
| 37 | [`tagihan`](#tagihan) | Tagihan per keluarga per periode; mendukung bayar sebagian |
| 38 | [`tanggapan_pengaduan`](#tanggapan_pengaduan) | Histori tindak lanjut pengaduan |
| 39 | [`target_pengumuman`](#target_pengumuman) | Target multi-wilayah pengumuman (opsional) |
| 40 | [`transaksi_kas`](#transaksi_kas) | Kas masuk/keluar; kas masuk dicatat setelah pembayaran terverifikasi |
| 41 | [`warga`](#warga) | Data individu warga. NIK sensitif: samarkan di API, akses terbatas |

### aturan_iuran

Aturan nominal/periode iuran; tarif bisa beda per RT dan jenis hunian

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_kategori_iuran` | bigint(20) unsigned | Tidak |  | FK → kategori_iuran.id |  |
| `id_rt` | bigint(20) unsigned | Ya | NULL | FK → rt.id | NULL = berlaku untuk semua RT |
| `jenis_hunian` | enum('milik_sendiri','kontrak','kos','kosong') | Ya | NULL |  | NULL = semua jenis hunian |
| `nominal` | decimal(15,2) | Tidak |  |  |  |
| `siklus_tagihan` | enum('bulanan','tahunan','sekali') | Tidak | bulanan |  |  |
| `hari_jatuh_tempo` | tinyint(3) unsigned | Tidak | 10 |  | Tanggal jatuh tempo tiap periode (1-28) |
| `boleh_cicilan` | tinyint(1) | Tidak | 1 |  |  |
| `berlaku_mulai` | date | Tidak |  |  |  |
| `berlaku_sampai` | date | Ya | NULL |  |  |
| `aktif` | tinyint(1) | Tidak | 1 |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### berkas

Metadata file/lampiran; isi file TIDAK disimpan di database

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `path_penyimpanan` | varchar(500) | Tidak |  |  | Lokasi di penyimpanan PRIVAT (di luar folder publik web) |
| `nama_asli` | varchar(255) | Tidak |  |  |  |
| `tipe_mime` | varchar(100) | Tidak |  |  |  |
| `ukuran` | bigint(20) unsigned | Tidak |  |  | Byte |
| `hash_berkas` | char(64) | Ya | NULL |  | SHA-256 isi berkas (opsional, untuk deteksi duplikat) |
| `diunggah_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |

### bukti_pembayaran

Bukti transfer; akses hanya pihak berwenang

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_pembayaran` | bigint(20) unsigned | Tidak |  | FK → pembayaran.id |  |
| `id_berkas` | bigint(20) unsigned | Tidak |  | FK → berkas.id |  |
| `diunggah_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `diunggah_pada` | datetime | Tidak | current_timestamp() |  |  |
| `status_verifikasi` | enum('menunggu','diterima','ditolak') | Tidak | menunggu |  |  |
| `catatan` | varchar(255) | Ya | NULL |  |  |

### cadangan_data

Riwayat pencadangan (F-026). Simpan file backup di luar repository

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Ya | NULL | FK → organisasi.id | NULL = cadangan seluruh platform |
| `path_berkas` | varchar(500) | Tidak |  |  |  |
| `jenis_cadangan` | enum('penuh','inkremental','per_organisasi') | Tidak | penuh |  |  |
| `status` | enum('berjalan','berhasil','gagal') | Tidak | berjalan |  |  |
| `ukuran` | bigint(20) unsigned | Ya | NULL |  |  |
| `terenkripsi` | tinyint(1) | Tidak | 1 |  |  |
| `dibuat_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id | NULL = dijalankan terjadwal |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `selesai_pada` | datetime | Ya | NULL |  |  |

### jadwal_cadangan

Jadwal backup penuh global yang diproses oleh `backend/scripts/run-scheduled-backup.php`.

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | tinyint(3) unsigned | Tidak | 1 | PK | Singleton, hanya baris `id = 1` |
| `aktif` | tinyint(1) | Tidak | 0 |  |  |
| `frekuensi` | enum('harian','mingguan') | Tidak | harian |  |  |
| `waktu` | time | Tidak | 02:00:00 |  | Zona waktu mengikuti `APP_TIMEZONE` |
| `hari_dalam_minggu` | tinyint(3) unsigned | Tidak | 1 |  | 1=Senin hingga 7=Minggu; dipakai untuk jadwal mingguan |
| `terakhir_dijalankan_pada` | datetime | Ya | NULL |  | Mencegah backup ganda dalam satu periode |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### izin_akses

Master hak akses rinci per modul/aksi

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `kode` | varchar(60) | Tidak |  | UK | Format modul.aksi, mis. tagihan.read |
| `nama` | varchar(100) | Tidak |  |  |  |
| `modul` | varchar(40) | Tidak |  | UK gabungan |  |
| `aksi` | enum('create','read','update','delete','approve') | Tidak |  | UK gabungan |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### jawaban_survei

Jawaban survei; satu jawaban per warga. Bila survei anonim, API tidak boleh menampilkan id_warga

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_survei` | bigint(20) unsigned | Tidak |  | FK → survei.id, UK gabungan |  |
| `id_warga` | bigint(20) unsigned | Tidak |  | FK → warga.id, UK gabungan |  |
| `penilaian` | tinyint(3) unsigned | Tidak |  |  | Skala 1-5 |
| `komentar` | varchar(1000) | Ya | NULL |  |  |
| `dijawab_pada` | datetime | Tidak | current_timestamp() |  |  |

### jenis_surat

Master jenis surat dan templatnya

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `kode` | varchar(20) | Tidak |  | UK gabungan | Dipakai dalam format nomor surat |
| `nama` | varchar(100) | Tidak |  |  |  |
| `templat` | mediumtext | Ya | NULL |  |  |
| `isian_wajib` | longtext | Ya | NULL |  | Daftar field tambahan yang harus diisi warga |
| `aktif` | tinyint(1) | Tidak | 1 |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### kategori_iuran

Master kategori iuran (kebersihan, keamanan, sosial, ...)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `nama` | varchar(100) | Tidak |  | UK gabungan |  |
| `jenis_iuran` | enum('wajib','sukarela') | Tidak | wajib |  |  |
| `deskripsi` | varchar(255) | Ya | NULL |  |  |
| `aktif` | tinyint(1) | Tidak | 1 |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### kategori_pengeluaran

Kategori pengeluaran kas

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `nama` | varchar(100) | Tidak |  | UK gabungan |  |
| `aktif` | tinyint(1) | Tidak | 1 |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### kegiatan

Agenda kegiatan warga (F-019)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_rt` | bigint(20) unsigned | Ya | NULL | FK → rt.id | NULL = kegiatan tingkat RW |
| `judul` | varchar(200) | Tidak |  |  |  |
| `deskripsi` | text | Ya | NULL |  |  |
| `jenis` | enum('kerja_bakti','rapat','posyandu','sosial','lainnya') | Tidak | lainnya |  |  |
| `mulai_pada` | datetime | Tidak |  |  |  |
| `selesai_pada` | datetime | Ya | NULL |  |  |
| `lokasi` | varchar(200) | Ya | NULL |  |  |
| `dibuat_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |

### kehadiran_kegiatan

RSVP/absensi kegiatan (opsional)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_kegiatan` | bigint(20) unsigned | Tidak |  | FK → kegiatan.id, UK gabungan |  |
| `id_warga` | bigint(20) unsigned | Tidak |  | FK → warga.id, UK gabungan |  |
| `status_kehadiran` | enum('akan_hadir','hadir','tidak_hadir') | Tidak | akan_hadir |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### keluarga

Data keluarga/rumah tangga. No. KK sensitif, batasi akses

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_rt` | bigint(20) unsigned | Tidak |  | FK → rt.id |  |
| `nomor_kk` | char(16) | Tidak |  | UK |  |
| `alamat` | varchar(255) | Tidak |  |  |  |
| `nomor_rumah` | varchar(20) | Ya | NULL |  |  |
| `jenis_hunian` | enum('milik_sendiri','kontrak','kos','kosong') | Tidak | milik_sendiri |  | Dipakai aturan_iuran (tarif per jenis hunian) |
| `id_kepala_keluarga` | bigint(20) unsigned | Ya | NULL | FK → warga.id |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |

### kode_verifikasi

Kode OTP registrasi/reset sandi (F-001); tabel tambahan di luar 40 tabel awal

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_pengguna` | bigint(20) unsigned | Tidak |  | FK → pengguna.id |  |
| `tujuan` | enum('registrasi','reset_sandi','login') | Tidak |  |  |  |
| `kanal` | enum('email','telepon') | Tidak |  |  |  |
| `hash_kode` | varchar(255) | Tidak |  |  | Hash dari kode OTP, bukan OTP asli |
| `jumlah_percobaan` | tinyint(3) unsigned | Tidak | 0 |  |  |
| `kedaluwarsa_pada` | datetime | Tidak |  |  |  |
| `digunakan_pada` | datetime | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### kontak_darurat

Direktori kontak darurat dan layanan (F-021)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `kategori` | enum('pengurus','keamanan','ambulans','puskesmas','pemadam_kebakaran','polisi','lainnya') | Tidak |  |  |  |
| `nama` | varchar(150) | Tidak |  |  |  |
| `telepon` | varchar(30) | Tidak |  |  |  |
| `alamat` | varchar(255) | Ya | NULL |  |  |
| `urutan` | smallint(5) unsigned | Tidak | 0 |  |  |
| `aktif` | tinyint(1) | Tidak | 1 |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### kuitansi

Kuitansi digital; terbit setelah pembayaran terverifikasi

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `id_pembayaran` | bigint(20) unsigned | Tidak |  | FK → pembayaran.id, UK |  |
| `nomor_kuitansi` | varchar(40) | Tidak |  | UK gabungan |  |
| `id_berkas` | bigint(20) unsigned | Ya | NULL | FK → berkas.id | File PDF kuitansi |
| `diterbitkan_pada` | datetime | Tidak | current_timestamp() |  |  |

### log_audit

Jejak aktivitas penting (F-023). Hanya INSERT; jangan di-UPDATE/DELETE oleh aplikasi

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Ya | NULL | FK → organisasi.id |  |
| `id_pengguna` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `aksi` | varchar(50) | Tidak |  |  | Mis. login, buat, ubah, hapus, verifikasi_pembayaran, setujui_surat |
| `nama_tabel` | varchar(64) | Ya | NULL |  |  |
| `id_data` | bigint(20) unsigned | Ya | NULL |  |  |
| `nilai_lama` | longtext | Ya | NULL |  |  |
| `nilai_baru` | longtext | Ya | NULL |  |  |
| `alamat_ip` | varchar(45) | Ya | NULL |  |  |
| `agen_pengguna` | varchar(255) | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### log_notifikasi

Log pengiriman notifikasi per kanal

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_notifikasi` | bigint(20) unsigned | Tidak |  | FK → notifikasi.id |  |
| `kanal` | enum('aplikasi','email','push','whatsapp') | Tidak |  |  |  |
| `tujuan` | varchar(150) | Ya | NULL |  |  |
| `status` | enum('antre','terkirim','gagal') | Tidak | antre |  |  |
| `pesan_galat` | varchar(255) | Ya | NULL |  |  |
| `dikirim_pada` | datetime | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### mutasi_warga

Riwayat mutasi warga (F-005)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_warga` | bigint(20) unsigned | Tidak |  | FK → warga.id |  |
| `jenis_mutasi` | enum('pindah_masuk','pindah_keluar','lahir','meninggal','perubahan_status') | Tidak |  |  |  |
| `tanggal_berlaku` | date | Tidak |  |  |  |
| `asal_tujuan` | varchar(255) | Ya | NULL |  | Asal (pindah masuk) atau tujuan (pindah keluar) |
| `catatan` | varchar(500) | Ya | NULL |  |  |
| `dicatat_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### notifikasi

Notifikasi aplikasi (F-018) dan pengingat iuran (F-014)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Ya | NULL | FK → organisasi.id |  |
| `id_pengguna` | bigint(20) unsigned | Tidak |  | FK → pengguna.id |  |
| `judul` | varchar(200) | Tidak |  |  |  |
| `isi` | varchar(500) | Tidak |  |  |  |
| `jenis` | enum('tagihan','pembayaran','surat','pengumuman','kegiatan','pengaduan','sistem') | Tidak |  |  |  |
| `tabel_referensi` | varchar(50) | Ya | NULL |  | Mis. tagihan, pengajuan_surat (untuk membuka detail) |
| `id_referensi` | bigint(20) unsigned | Ya | NULL |  |  |
| `dibaca_pada` | datetime | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### organisasi

Induk lingkungan/perumahan (multi-organisasi)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `kode` | varchar(20) | Tidak |  | UK |  |
| `nama` | varchar(150) | Tidak |  |  |  |
| `alamat` | varchar(255) | Ya | NULL |  |  |
| `status` | enum('aktif','nonaktif') | Tidak | aktif |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |

### pembayaran

Pembayaran tagihan; satu tagihan bisa punya banyak pembayaran/cicilan

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_tagihan` | bigint(20) unsigned | Tidak |  | FK → tagihan.id |  |
| `id_pengguna_pembayar` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id | NULL bila tunai dicatat bendahara untuk warga tanpa akun |
| `nominal` | decimal(15,2) | Tidak |  |  |  |
| `metode` | enum('qris','transfer','tunai') | Tidak |  |  |  |
| `status` | enum('menunggu_verifikasi','terverifikasi','ditolak','batal') | Tidak | menunggu_verifikasi |  |  |
| `referensi_pembayaran` | varchar(100) | Ya | NULL |  | Kode referensi QRIS/transfer |
| `dibayar_pada` | datetime | Tidak |  |  |  |
| `diverifikasi_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `diverifikasi_pada` | datetime | Ya | NULL |  |  |
| `catatan_verifikasi` | varchar(255) | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### pengaduan

Laporan keluhan/kejadian (F-020)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_warga` | bigint(20) unsigned | Tidak |  | FK → warga.id |  |
| `kategori` | enum('kehilangan','keamanan','fasilitas_rusak','kebersihan','lainnya') | Tidak |  |  |  |
| `judul` | varchar(200) | Tidak |  |  |  |
| `deskripsi` | text | Tidak |  |  |  |
| `status` | enum('baru','diproses','selesai','ditolak') | Tidak | baru |  |  |
| `bersifat_privat` | tinyint(1) | Tidak | 0 |  | 1 = hanya pengurus yang dapat melihat |
| `ditugaskan_ke` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `id_berkas` | bigint(20) unsigned | Ya | NULL | FK → berkas.id | Satu lampiran (foto) opsional |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### pengajuan_surat

Pengajuan surat online (F-006)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `id_warga` | bigint(20) unsigned | Tidak |  | FK → warga.id |  |
| `id_jenis_surat` | bigint(20) unsigned | Tidak |  | FK → jenis_surat.id |  |
| `id_pengguna_pengaju` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `keperluan` | varchar(255) | Tidak |  |  |  |
| `data_isian` | longtext | Ya | NULL |  |  |
| `status` | enum('diajukan','diproses','disetujui','ditolak','diterbitkan','dibatalkan') | Tidak | diajukan |  |  |
| `diajukan_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diproses_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `nomor_surat` | varchar(60) | Ya | NULL | UK gabungan | Terisi saat surat diterbitkan |
| `diterbitkan_pada` | datetime | Ya | NULL |  |  |
| `id_berkas` | bigint(20) unsigned | Ya | NULL | FK → berkas.id | File PDF surat hasil cetak |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### pengaturan

Konfigurasi per lingkungan: identitas, format nomor surat/kuitansi, preferensi

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `kunci_pengaturan` | varchar(80) | Tidak |  | UK gabungan |  |
| `nilai_pengaturan` | text | Ya | NULL |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### pengguna

Akun seluruh pengguna

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_warga` | bigint(20) unsigned | Ya | NULL | FK → warga.id, UK | Akun terhubung ke warga; NULL untuk Super Admin |
| `nama` | varchar(150) | Tidak |  |  |  |
| `email` | varchar(150) | Ya | NULL | UK |  |
| `telepon` | varchar(20) | Ya | NULL | UK |  |
| `hash_kata_sandi` | varchar(255) | Tidak |  |  | Hasil password_hash() PHP, JANGAN simpan teks biasa |
| `status` | enum('menunggu_verifikasi','aktif','ditangguhkan','nonaktif') | Tidak | menunggu_verifikasi |  |  |
| `email_terverifikasi_pada` | datetime | Ya | NULL |  |  |
| `telepon_terverifikasi_pada` | datetime | Ya | NULL |  |  |
| `percobaan_login_gagal` | smallint(5) unsigned | Tidak | 0 |  |  |
| `terkunci_sampai` | datetime | Ya | NULL |  | Pembatasan percobaan login (F-024) |
| `login_terakhir_pada` | datetime | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |

### pengumuman

Pengumuman RT/RW

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_rt` | bigint(20) unsigned | Ya | NULL | FK → rt.id | NULL = tingkat RW / seluruh organisasi |
| `judul` | varchar(200) | Tidak |  |  |  |
| `isi` | text | Tidak |  |  |  |
| `dibuat_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `dipublikasikan_pada` | datetime | Ya | NULL |  |  |
| `kedaluwarsa_pada` | datetime | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |

### penugasan_pengguna

Penempatan akun ke peran dan wilayah; satu pengguna bisa punya banyak penugasan

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_pengguna` | bigint(20) unsigned | Tidak |  | FK → pengguna.id |  |
| `id_peran` | bigint(20) unsigned | Tidak |  | FK → peran.id |  |
| `id_organisasi` | bigint(20) unsigned | Ya | NULL | FK → organisasi.id | NULL hanya untuk Super Admin (lintas organisasi) |
| `id_rw` | bigint(20) unsigned | Ya | NULL | FK → rw.id |  |
| `id_rt` | bigint(20) unsigned | Ya | NULL | FK → rt.id |  |
| `aktif` | tinyint(1) | Tidak | 1 |  |  |
| `mulai_pada` | date | Ya | NULL |  |  |
| `selesai_pada` | date | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### peran

Master peran pengguna

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `kode` | varchar(30) | Tidak |  | UK |  |
| `nama` | varchar(50) | Tidak |  | UK |  |
| `deskripsi` | varchar(255) | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### peran_izin_akses

Relasi peran dan izin akses

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_peran` | bigint(20) unsigned | Tidak |  | FK → peran.id, UK gabungan |  |
| `id_izin_akses` | bigint(20) unsigned | Tidak |  | FK → izin_akses.id, UK gabungan |  |
| `terbatas` | tinyint(1) | Tidak | 0 |  | 1 = izin bertanda * di matriks (hanya data milik sendiri / wilayahnya sendiri) |

### periode_tagihan

Periode penagihan; UNIQUE mencegah periode ganda

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `nama` | varchar(50) | Tidak |  |  | Contoh: Oktober 2026 |
| `periode_mulai` | date | Tidak |  | UK gabungan |  |
| `periode_akhir` | date | Tidak |  | UK gabungan |  |
| `status` | enum('draft','terbit','ditutup') | Tidak | draft |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### persetujuan_surat

Riwayat persetujuan surat (F-007)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_pengajuan_surat` | bigint(20) unsigned | Tidak |  | FK → pengajuan_surat.id |  |
| `id_pengguna_penyetuju` | bigint(20) unsigned | Tidak |  | FK → pengguna.id |  |
| `tahap` | tinyint(3) unsigned | Tidak | 1 |  | Mendukung persetujuan bertahap (RT lalu RW) |
| `keputusan` | enum('setuju','tolak','revisi') | Tidak |  |  |  |
| `catatan` | varchar(500) | Ya | NULL |  |  |
| `diputuskan_pada` | datetime | Tidak | current_timestamp() |  |  |

### rincian_tagihan

Komponen tagihan; satu tagihan bisa berisi beberapa kategori iuran

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_tagihan` | bigint(20) unsigned | Tidak |  | FK → tagihan.id, UK gabungan |  |
| `id_kategori_iuran` | bigint(20) unsigned | Tidak |  | FK → kategori_iuran.id, UK gabungan |  |
| `deskripsi` | varchar(255) | Ya | NULL |  |  |
| `nominal` | decimal(15,2) | Tidak |  |  |  |

### rt

Data RT; berada di bawah RW

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_rw` | bigint(20) unsigned | Tidak |  | FK → rw.id, UK gabungan |  |
| `nomor_rt` | varchar(5) | Tidak |  | UK gabungan |  |
| `nama_ketua` | varchar(100) | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |

### rw

Data RW; satu organisasi punya beberapa RW

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `nomor_rw` | varchar(5) | Tidak |  | UK gabungan |  |
| `nama_ketua` | varchar(100) | Ya | NULL |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |

### sesi_pengguna

Sesi/perangkat aktif pengguna (F-024)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_pengguna` | bigint(20) unsigned | Tidak |  | FK → pengguna.id |  |
| `nama_perangkat` | varchar(150) | Ya | NULL |  |  |
| `hash_token` | char(64) | Tidak |  | UK | SHA-256 dari token; token asli tidak disimpan |
| `alamat_ip` | varchar(45) | Ya | NULL |  |  |
| `agen_pengguna` | varchar(255) | Ya | NULL |  |  |
| `terakhir_aktif_pada` | datetime | Ya | NULL |  |  |
| `kedaluwarsa_pada` | datetime | Ya | NULL |  |  |
| `dicabut_pada` | datetime | Ya | NULL |  | Diisi saat logout / keluar dari perangkat lain |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### survei

Survei kepuasan warga (F-022)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `judul` | varchar(200) | Tidak |  |  |  |
| `deskripsi` | varchar(500) | Ya | NULL |  |  |
| `dimulai_pada` | datetime | Tidak |  |  |  |
| `berakhir_pada` | datetime | Tidak |  |  |  |
| `anonim` | tinyint(1) | Tidak | 0 |  |  |
| `dibuat_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### tagihan

Tagihan per keluarga per periode; mendukung bayar sebagian

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id, UK gabungan |  |
| `id_keluarga` | bigint(20) unsigned | Tidak |  | FK → keluarga.id, UK gabungan |  |
| `id_periode_tagihan` | bigint(20) unsigned | Tidak |  | FK → periode_tagihan.id, UK gabungan |  |
| `nomor_tagihan` | varchar(40) | Tidak |  | UK gabungan |  |
| `total_nominal` | decimal(15,2) | Tidak | 0.00 |  |  |
| `nominal_dibayar` | decimal(15,2) | Tidak | 0.00 |  |  |
| `status` | enum('belum_dibayar','sebagian','lunas','lewat_jatuh_tempo','batal') | Tidak | belum_dibayar |  |  |
| `tanggal_jatuh_tempo` | date | Tidak |  |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### tanggapan_pengaduan

Histori tindak lanjut pengaduan

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_pengaduan` | bigint(20) unsigned | Tidak |  | FK → pengaduan.id |  |
| `id_pengguna_penanggap` | bigint(20) unsigned | Tidak |  | FK → pengguna.id |  |
| `tanggapan` | text | Tidak |  |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |

### target_pengumuman

Target multi-wilayah pengumuman (opsional)

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_pengumuman` | bigint(20) unsigned | Tidak |  | FK → pengumuman.id |  |
| `id_rw` | bigint(20) unsigned | Ya | NULL | FK → rw.id |  |
| `id_rt` | bigint(20) unsigned | Ya | NULL | FK → rt.id |  |

### transaksi_kas

Kas masuk/keluar; kas masuk dicatat setelah pembayaran terverifikasi

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `jenis_transaksi` | enum('masuk','keluar') | Tidak |  |  |  |
| `id_kategori_pengeluaran` | bigint(20) unsigned | Ya | NULL | FK → kategori_pengeluaran.id | Wajib untuk kas keluar |
| `id_pembayaran` | bigint(20) unsigned | Ya | NULL | FK → pembayaran.id, UK | Terisi untuk kas masuk dari pembayaran terverifikasi |
| `nominal` | decimal(15,2) | Tidak |  |  |  |
| `tanggal_transaksi` | date | Tidak |  |  |  |
| `keterangan` | varchar(255) | Ya | NULL |  |  |
| `id_berkas` | bigint(20) unsigned | Ya | NULL | FK → berkas.id | Lampiran bukti transaksi |
| `dicatat_oleh` | bigint(20) unsigned | Ya | NULL | FK → pengguna.id |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |

### warga

Data individu warga. NIK sensitif: samarkan di API, akses terbatas

| Kolom | Tipe | Null | Default | Kunci | Keterangan |
|---|---|---|---|---|---|
| `id` | bigint(20) unsigned | Tidak | auto | PK |  |
| `id_organisasi` | bigint(20) unsigned | Tidak |  | FK → organisasi.id |  |
| `id_keluarga` | bigint(20) unsigned | Tidak |  | FK → keluarga.id |  |
| `nik` | char(16) | Tidak |  | UK |  |
| `nama_lengkap` | varchar(150) | Tidak |  |  |  |
| `tempat_lahir` | varchar(100) | Ya | NULL |  |  |
| `tanggal_lahir` | date | Ya | NULL |  |  |
| `jenis_kelamin` | enum('L','P') | Tidak |  |  |  |
| `hubungan_keluarga` | enum('kepala_keluarga','suami','istri','anak','orang_tua','famili_lain','lainnya') | Tidak | lainnya |  |  |
| `pekerjaan` | varchar(100) | Ya | NULL |  |  |
| `telepon` | varchar(20) | Ya | NULL |  |  |
| `status_tinggal` | enum('tetap','kontrak','kos','sementara') | Tidak | tetap |  |  |
| `status` | enum('aktif','pindah','meninggal','nonaktif') | Tidak | aktif |  |  |
| `dibuat_pada` | datetime | Tidak | current_timestamp() |  |  |
| `diperbarui_pada` | datetime | Tidak | current_timestamp() |  |  |
| `dihapus_pada` | datetime | Ya | NULL |  |  |
