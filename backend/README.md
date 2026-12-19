# Backend REST API

Backend ini memakai PHP native dan PDO MySQL tanpa framework. Database hanya diakses dari backend; halaman web memakai JSON API.

## Menjalankan lokal

Persyaratan: PHP 7.4+ dengan ekstensi `pdo_mysql` dan `openssl`, Composer untuk dependensi SMTP, serta MySQL/MariaDB. WhatsApp Cloud API juga memerlukan ekstensi PHP `curl`.

1. Salin `backend/.env.example` menjadi `backend/.env`, lalu sesuaikan kredensial MySQL.
2. Buat kunci enkripsi backup baru, lalu isi `BACKUP_ENCRYPTION_KEY` di `backend/.env`. Kunci harus berupa 64 karakter heksadesimal; simpan salinan kunci secara aman dan terpisah dari server.

   ```powershell
   php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
   ```

3. Buat database dengan mengimpor `database/migrations/schema.sql`, lalu `database/migrations/seed.sql` melalui phpMyAdmin atau MySQL. Untuk database lama, jalankan migrasi `001_jadwal_cadangan.sql` dan `002_password_reset.sql` satu kali.
4. Dari folder `SISTEM-RT-RW`, jalankan:

   ```powershell
   php -S 127.0.0.1:8000 -t web backend/public/router.php
   ```

4. Buka `http://127.0.0.1:8000/`. Jangan membuka `web/index.html` langsung dengan `file://`, karena browser tidak dapat mengirim cookie sesi ke API.

Untuk XAMPP, letakkan repository di dalam `htdocs`, aktifkan `mod_rewrite`, dan izinkan `.htaccess`. Halaman web menggunakan alamat API relatif sehingga frontend dan backend tetap satu origin.

### Pengiriman tautan lupa kata sandi

Fitur pemulihan mengirim tautan ke salah satu kanal yang dipilih pengguna. Untuk keamanan, gunakan situs publik HTTPS dan isi `APP_PUBLIC_URL` di `backend/.env` dengan URL situs tersebut. Jangan gunakan `localhost` atau alamat HTTP untuk tautan reset yang dikirim ke pengguna.

Untuk email, isi `SMTP_HOST`, `SMTP_PORT`, `SMTP_ENCRYPTION`, `SMTP_FROM_ADDRESS`, `SMTP_USERNAME`, dan `SMTP_PASSWORD` dengan konfigurasi provider SMTP. Nama pengirim dapat diubah melalui `SMTP_FROM_NAME`. Setelah dependensi tersedia, jalankan `composer install` dari folder `backend`.

Untuk WhatsApp, siapkan WhatsApp Cloud API Meta, lalu isi `WHATSAPP_GRAPH_API_VERSION`, `WHATSAPP_ACCESS_TOKEN`, `WHATSAPP_PHONE_NUMBER_ID`, dan `WHATSAPP_TEMPLATE_NAME`. Template pesan harus disetujui Meta sebagai template utility dengan satu placeholder body (`{{1}}`) untuk tautan reset, misalnya: `Permintaan ganti kata sandi: {{1}}. Tautan berlaku 30 menit.` `WHATSAPP_TEMPLATE_LANGUAGE` harus cocok dengan bahasa template; `WHATSAPP_DEFAULT_COUNTRY_CODE` (bawaan `62`) dipakai untuk nomor lokal berawalan `0`. Simpan kredensial hanya di `backend/.env`, jangan commit atau kirim melalui chat.

Tautan reset berlaku 30 menit dan hanya dapat digunakan sekali. Permintaan dibatasi maksimal lima kali per akun per jam. Setelah kata sandi berhasil diganti, seluruh sesi login akun tersebut dicabut. Jika provider gagal mengirim, API menampilkan kegagalan dan token yang tidak terkirim dibatalkan.

Akun demo setelah mengimpor seed:

```text
Email: adminrw@contoh.test
Kata sandi: Password123
```

Seluruh akun dummy di seed menggunakan kata sandi tersebut. Seed hanya untuk database pengembangan kosong; jangan dijalankan ulang pada database yang sudah berisi data.

## Endpoint yang tersedia

Semua respons JSON menggunakan format `{ "data": ... }` atau `{ "error": { "code": "...", "message": "..." } }`.

| Metode | Endpoint | Keterangan |
|---|---|---|
| `GET` | `/api/v1/health` | Memeriksa koneksi database |
| `POST` | `/api/v1/auth/login` | Masuk dengan email/telepon dan kata sandi |
| `POST` | `/api/v1/auth/register` | Mendaftarkan akun baru berstatus menunggu persetujuan |
| `GET` | `/api/v1/auth/me` | Mendapatkan pengguna dari sesi aktif |
| `POST` | `/api/v1/auth/logout` | Mencabut sesi aktif |
| `PATCH` | `/api/v1/auth/profile` | Mengubah nama dan kontak akun sendiri |
| `POST` | `/api/v1/auth/password` | Mengganti kata sandi dengan verifikasi kata sandi saat ini |
| `POST` | `/api/v1/auth/password-reset/request` | Meminta tautan reset kata sandi melalui email atau WhatsApp |
| `POST` | `/api/v1/auth/password-reset/complete` | Mengganti kata sandi dengan token reset satu kali |
| `GET` | `/api/v1/registrations/pending` | Daftar registrasi yang dapat ditinjau admin/Ketua RW/Ketua RT |
| `POST` | `/api/v1/registrations/{id}/approve` | Menyetujui akun sebagai Warga dan menghubungkannya ke data warga |
| `POST` | `/api/v1/registrations/{id}/reject` | Menolak dan menonaktifkan pendaftaran sesuai wilayah |
| `PATCH` | `/api/v1/users/{id}/assignment` | Mengubah peran dan penugasan wilayah sesuai izin |
| `POST` | `/api/v1/sessions/{id}/revoke` | Mencabut sesi perangkat lain milik pengguna aktif |
| `POST` | `/api/v1/letters` | Mengirim pengajuan surat milik warga yang sedang masuk |
| `POST` | `/api/v1/letters/{id}/decision` | Persetujuan RT lalu RW; RW menerbitkan surat |
| `POST` | `/api/v1/families` | Membuat data keluarga |
| `PATCH` | `/api/v1/families/{id}` | Mengubah data keluarga |
| `DELETE` | `/api/v1/families/{id}` | Mengarsipkan keluarga yang belum memiliki warga/tagihan |
| `POST` | `/api/v1/regions/rw` | Menambah RW (Super Admin/Admin RW) |
| `POST` | `/api/v1/regions/rt` | Menambah RT di dalam RW (Super Admin/Admin RW) |
| `POST` | `/api/v1/residents` | Menambahkan warga ke keluarga |
| `POST` | `/api/v1/mutations` | Mengajukan mutasi warga sesuai wilayah |
| `POST` | `/api/v1/mutations/{id}/decision` | Persetujuan RT lalu RW untuk mutasi |
| `PATCH` | `/api/v1/residents/{id}` | Mengubah profil warga tanpa mengubah NIK |
| `DELETE` | `/api/v1/residents/{id}` | Menonaktifkan dan mengarsipkan warga |
| `POST` | `/api/v1/invoices` | Membuat tagihan beserta rincian kategori |
| `POST` | `/api/v1/billing-periods` | Membuat dan menerbitkan periode tagihan |
| `POST` | `/api/v1/invoices/generate` | Membuat tagihan dari aturan aktif untuk keluarga dalam cakupan akun |
| `POST` | `/api/v1/fee-categories` | Membuat kategori iuran |
| `PATCH` | `/api/v1/fee-categories/{id}` | Mengubah kategori iuran |
| `DELETE` | `/api/v1/fee-categories/{id}` | Menonaktifkan kategori iuran |
| `POST` | `/api/v1/fee-rules` | Membuat aturan tarif berdasarkan kategori/wilayah |
| `PATCH` | `/api/v1/fee-rules/{id}` | Mengubah nominal/tanggal jatuh tempo aturan |
| `DELETE` | `/api/v1/fee-rules/{id}` | Menonaktifkan aturan tarif dalam cakupan akun |
| `POST` | `/api/v1/payments` | Mencatat pembayaran; warga hanya dapat membayar tagihan keluarganya |
| `GET` | `/api/v1/payments/{id}/receipt` | Mengambil kuitansi pembayaran yang sudah diverifikasi |
| `POST` | `/api/v1/cash-transactions` | Mencatat transaksi kas masuk/keluar sesuai izin keuangan |
| `PATCH` | `/api/v1/invoices/{id}` | Mengubah tagihan tanpa riwayat pembayaran |
| `DELETE` | `/api/v1/invoices/{id}` | Membatalkan tagihan yang belum memiliki pembayaran |
| `POST` | `/api/v1/payments/{id}/decision` | Memverifikasi atau menolak pembayaran |
| `POST` | `/api/v1/announcements` | Membuat draf atau menerbitkan pengumuman |
| `PATCH` | `/api/v1/announcements/{id}` | Mengubah pengumuman |
| `DELETE` | `/api/v1/announcements/{id}` | Mengarsipkan pengumuman |
| `POST` | `/api/v1/activities` | Membuat kegiatan |
| `PATCH` | `/api/v1/activities/{id}` | Mengubah kegiatan |
| `DELETE` | `/api/v1/activities/{id}` | Mengarsipkan kegiatan |
| `POST` | `/api/v1/activities/{id}/attendance` | Menyimpan konfirmasi kehadiran warga untuk kegiatan |
| `POST` | `/api/v1/surveys/{id}/responses` | Menyimpan atau memperbarui jawaban survei warga |
| `POST` | `/api/v1/complaints` | Mengirim pengaduan milik warga yang terhubung ke akun |
| `POST` | `/api/v1/complaints/{id}/decision` | Persetujuan RT lalu RW atau tindak lanjut pengaduan |
| `GET` | `/api/v1/dashboard/summary` | Statistik warga, keluarga, tagihan, dan kas |
| `GET` | `/api/v1/reports/cash-flow` | Rekap arus kas enam bulan; tidak menampilkan agregat ke akses terbatas |
| `GET` | `/api/v1/announcements?limit=5` | Pengumuman yang terlihat di wilayah pengguna |
| `GET` | `/api/v1/notifications?limit=5` | Notifikasi milik pengguna dan jumlah yang belum dibaca |
| `POST` | `/api/v1/notifications/{id}/read` | Menandai notifikasi milik pengguna sebagai dibaca |
| `POST` | `/api/v1/notifications/read-all` | Menandai semua notifikasi milik pengguna sebagai dibaca |
| `GET` | `/api/v1/resources/{resource}` | Daftar data fitur dengan izin dan batas wilayah |
| `GET` | `/api/v1/backups/schedule` | Membaca jadwal backup (Super Admin) |
| `PUT` | `/api/v1/backups/schedule` | Menyimpan jadwal harian/mingguan (Super Admin) |
| `GET` | `/api/v1/backups` | Daftar file backup terenkripsi yang tersedia (Super Admin) |
| `POST` | `/api/v1/backups` | Membuat backup penuh terenkripsi sekarang (Super Admin) |
| `GET` | `/api/v1/backups/{id}/download` | Mengunduh file backup terenkripsi (Super Admin) |
| `POST` | `/api/v1/backups/{id}/restore` | Memulihkan database dari backup (Super Admin) |

Body login:

```json
{
  "identity": "adminrw@contoh.test",
  "password": "Password123",
  "client": "web"
}
```

Web dapat menghilangkan properti `client` (default `web`); token hanya dikirim lewat cookie `HttpOnly`, `SameSite=Lax`, dan `Secure` ketika HTTPS aktif. Aplikasi native mengirim `client: "mobile"` atau `client: "desktop"` dan menerima `accessToken`. Kirim token pada setiap permintaan berikutnya dengan header `Authorization: Bearer <accessToken>`. Token native sama dengan token cookie; hanya hash SHA-256 yang disimpan di `sesi_pengguna`. Logout mencabut token yang digunakan. Kata sandi diverifikasi dengan `password_verify()`. Lima kegagalan login mengunci akun selama 15 menit.

Untuk aplikasi web lintas origin, isi `APP_CORS_ALLOWED_ORIGINS` pada `backend/.env` dengan daftar origin frontend yang dipisahkan koma, tanpa wildcard, misalnya `https://web.contoh.test,https://admin.contoh.test`. Biarkan kosong jika frontend satu origin. CORS memakai allowlist eksplisit dan mengizinkan header `Authorization`.

### Keamanan query dan sesi API

Koneksi PDO memakai prepared statements native (`PDO::ATTR_EMULATE_PREPARES = false`). Nilai dari request harus dikirim sebagai parameter `prepare()`/`execute()` atau `bindValue()`; jangan menyisipkan input pengguna ke teks SQL. Nama tabel/kolom tidak dapat di-bind, sehingga fragmen tersebut hanya boleh berasal dari allowlist atau identifier internal yang divalidasi. Query langsung yang tersisa memakai SQL konstan atau identifier backup tervalidasi.

Endpoint data dan aksi memerlukan sesi aktif. Web memakai cookie `HttpOnly`; Mobile/Desktop memakai bearer session token acak pada `Authorization: Bearer ...`. Server menyimpan hash SHA-256 token, memvalidasi masa berlaku/status akun, dan tetap memeriksa izin serta cakupan wilayah. Logout memerlukan sesi valid. Endpoint tanpa sesi dibatasi pada health check, login, registrasi tertunda, permintaan/penyelesaian reset kata sandi, serta `OPTIONS` preflight CORS dari origin allowlist; endpoint publik ini tidak menyediakan akses ke data operasional.

Endpoint data memeriksa izin pada `peran_izin_akses`/`izin_akses`, membatasi query berdasarkan organisasi/wilayah, dan menolak data yang tidak aman untuk akses terbatas. Daftar resource, filter, dan format respons ada di [`documentation/API/README.md`](../documentation/API/README.md). Endpoint API mengembalikan error generik dan detail teknis hanya dicatat pada log server.

Registrasi harus menggunakan nomor telepon yang sama dengan data warga aktif. Pendaftar tidak dapat masuk atau memilih peran sebelum admin, Ketua RW, atau Ketua RT menyetujuinya. Persetujuan hanya mengaktifkan peran Warga dan menghubungkan akun berdasarkan telepon; perubahan peran tidak dapat dilakukan sendiri dari profil. Kata sandi memakai hash `password_hash()`, dan perubahan kata sandi mencabut sesi lain milik pengguna.

Pengurus yang berwenang dapat menolak pendaftaran sesuai wilayah; akun yang ditolak dinonaktifkan. Penetapan peran memeriksa izin dan wilayah, melarang Admin RW menetapkan peran Super Admin/Admin RW, dan membatasi Super Admin hanya kepada Super Admin. Pengguna hanya dapat mencabut sesi perangkat lain miliknya sendiri; sesi yang sedang digunakan tidak dapat dicabut dari endpoint tersebut.

Pengajuan surat, mutasi, dan pengaduan memiliki dua tahap persetujuan: Ketua RT terlebih dahulu, lalu Admin RW/Ketua RW. Penolakan pada salah satu tahap menutup pengajuan. Surat diterbitkan hanya setelah persetujuan RW; perubahan status warga akibat mutasi juga diterapkan setelah persetujuan RW; pengaduan yang disetujui RW masuk ke status `diproses`.

Database yang sudah ada perlu menjalankan `database/migrations/003_approval_regions_and_family_address.sql` satu kali untuk menambahkan status/tahap persetujuan, izin peran, dan komponen alamat keluarga. Keluarga baru menerima `rtId`, `familyNumber`, `address` (nama jalan/gang), `houseNumber`, `kelurahan`, `kecamatan`, `city`, `postalCode`, dan `housingType`. Data alamat lama tetap tersimpan; field alamat baru yang belum terisi akan kosong.

Ekspor laporan PDF/Excel membaca resource kas, tagihan, dan pembayaran melalui API dengan batas izin dan wilayah. API operasi tulis memvalidasi organisasi/wilayah, izin, status transaksi, dan menulis audit log. NIK dan nomor KK tidak dikembalikan pada resource umum; hindari menaruh data tersebut pada log.

Operasi tulis hanya tersedia pada endpoint spesifik yang memvalidasi data, izin, organisasi/wilayah, audit log, dan transaksi bisnis. Jangan menambah operasi tulis generik ke tabel.

### Ekspor, backup terjadwal, dan pemulihan

Ekspor CSV pada web hanya mengambil resource yang diizinkan untuk akun aktif; endpoint resource tetap menerapkan batas organisasi/wilayah dan akses terbatas. File backup penuh mencakup tabel database aplikasi, dienkripsi dengan AES-256-GCM, dan disimpan di `backend/storage/backups` di luar web root. Pemulihan hanya untuk Super Admin, memeriksa kecocokan struktur tabel, membuat backup pengaman terlebih dahulu, lalu mengganti data aplikasi dalam transaksi. Pemulihan dapat mengakhiri sesi login yang tidak ada pada backup terpilih. Jangan kehilangan atau mengganti `BACKUP_ENCRYPTION_KEY`: file backup tidak dapat dibuka tanpa kunci yang sama.

Jadwal hanya berjalan jika host menjalankan skrip backend setiap menit. Contoh cron Linux:

```cron
* * * * * /usr/bin/php /path/to/SISTEM-RT-RW/backend/scripts/run-scheduled-backup.php
```

Di Windows, buat tugas Task Scheduler yang menjalankan `php.exe` dengan argumen path lengkap ke `backend\scripts\run-scheduled-backup.php`, berulang setiap satu menit. Kegagalan backup dicatat pada log PHP/server dan status riwayat backup.
