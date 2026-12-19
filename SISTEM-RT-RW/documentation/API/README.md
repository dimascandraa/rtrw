# Referensi REST API v1

Semua aplikasi (web, mobile, dan desktop) menggunakan backend yang sama. Backend adalah satu-satunya pihak yang mengakses MySQL.

## Dasar

- Base path: `/api/v1`
- Format request dan response: JSON UTF-8
- Sukses: `{ "data": ... }`
- Gagal: `{ "error": { "code": "...", "message": "..." } }`
- Endpoint yang membaca atau mengubah data memerlukan sesi aktif. Pengecualian tanpa sesi: `GET /health`, `POST /auth/login`, `POST /auth/register`, `POST /auth/password-reset/request`, dan `POST /auth/password-reset/complete`. `OPTIONS` hanya menjawab preflight CORS dari origin yang diizinkan. `POST /auth/logout` memerlukan sesi aktif.
- Backend menggunakan PDO native prepared statements (`PDO::ATTR_EMULATE_PREPARES = false`) untuk nilai query. Fragmen SQL dinamis hanya berasal dari allowlist/internal code; identifier backup divalidasi sebelum dimasukkan ke SQL.
- Resource list memakai `limit` (default 50, maksimum 100), `offset` (default 0), dan `search` (maksimum 100 karakter).
- Respons list: `{ "data": { "items": [...], "pagination": { "limit": 50, "offset": 0, "hasMore": true } } }`

## Autentikasi lintas platform

Web menggunakan cookie sesi HttpOnly same-origin. Aplikasi native meminta token pada login:

```http
POST /api/v1/auth/login
Content-Type: application/json

{
  "identity": "adminrw@contoh.test",
  "password": "Password123",
  "client": "mobile"
}
```

Gunakan `client: "mobile"` atau `client: "desktop"` agar respons login menyertakan `accessToken`. Simpan token di penyimpanan aman platform, bukan di log atau penyimpanan yang dapat dibaca halaman lain. Implementasi Mobile saat ini hanya menyimpan token di memori runtime; token tidak dipersistenkan dan pengguna login kembali setelah aplikasi dimulai ulang. Desktop juga tidak menyimpan token ke disk.

```http
Authorization: Bearer <accessToken>
```

`client` untuk web boleh dihilangkan atau bernilai `web`; token tidak dikembalikan ke JavaScript web. `POST /api/v1/auth/logout` memerlukan token/cookie sesi valid dan mencabut sesi tersebut. Untuk web lintas origin, konfigurasi `APP_CORS_ALLOWED_ORIGINS` sebagai allowlist origin di `backend/.env`.

Mobile Capacitor meminta alamat backend HTTPS dari halaman login, lalu mengirim `client: "mobile"` saat login dan `Authorization: Bearer <accessToken>` pada permintaan API berikutnya. Alamat backend disimpan lokal di perangkat, sedangkan token hanya berada di memori aplikasi. Daftarkan origin WebView Android yang tepat dalam `APP_CORS_ALLOWED_ORIGINS` (umumnya `https://localhost` pada konfigurasi Capacitor Android bawaan); jangan memakai wildcard. Permintaan Mobile tidak mengirim cookie sesi (`credentials: omit`). Detail pengaturan ada di [`mobile/README.md`](../../mobile/README.md).

Respons login dan `GET /auth/me` menyertakan `user.residentId` (jika akun tertaut ke warga), serta daftar `user.permissions` dan `user.restrictedPermissions`. Daftar izin dipakai aplikasi untuk menyembunyikan menu yang tidak tersedia bagi peran pengguna; izin terbatas menandai akses yang hanya berlaku untuk data milik sendiri atau wilayah yang ditugaskan. Backend tetap memeriksa izin pada setiap endpoint.

## Endpoint

| Metode | Path | Resource / penggunaan |
|---|---|---|
| `GET` | `/health` | Status database |
| `POST` | `/auth/login` | Membuat sesi |
| `POST` | `/auth/register` | Mendaftar akun dalam status menunggu verifikasi |
| `POST` | `/auth/password-reset/request` | Meminta tautan reset ke email atau WhatsApp pada akun aktif |
| `POST` | `/auth/password-reset/complete` | Mengganti kata sandi dengan token reset satu kali |
| `GET` | `/auth/me` | Pengguna, wilayah, dan izin sesi |
| `POST` | `/auth/logout` | Mencabut sesi aktif |
| `PATCH` | `/auth/profile` | Mengubah profil sendiri |
| `POST` | `/auth/password` | Mengganti kata sandi dengan verifikasi sandi saat ini |
| `GET` | `/registrations/pending` | Pendaftaran yang dapat ditinjau pengurus wilayah |
| `POST` | `/registrations/{id}/approve` | Menyetujui pendaftaran sebagai Warga |
| `POST` | `/registrations/{id}/reject` | Menolak pendaftaran dan menonaktifkan akun sesuai wilayah |
| `PATCH` | `/users/{id}/assignment` | Mengubah peran dan penugasan organisasi/wilayah dengan izin `pengguna.update` |
| `POST` | `/sessions/{id}/revoke` | Mencabut sesi perangkat milik akun aktif, kecuali sesi saat ini |
| `POST` | `/letters` | Mengirim pengajuan surat warga |
| `POST` | `/letters/{id}/decision` | Persetujuan RT lalu RW; RW menerbitkan surat |
| `POST` | `/families` | Membuat data keluarga |
| `PATCH` | `/families/{id}` | Mengubah alamat terstruktur dan wilayah keluarga |
| `DELETE` | `/families/{id}` | Menghapus keluarga yang belum memiliki warga/tagihan |
| `POST` | `/regions/rw` | Menambah RW (Super Admin/Admin RW) |
| `POST` | `/regions/rt` | Menambah RT di dalam RW (Super Admin/Admin RW) |
| `POST` | `/residents` | Menambahkan warga ke keluarga dalam wilayah |
| `POST` | `/mutations` | Mengajukan mutasi warga untuk persetujuan |
| `POST` | `/mutations/{id}/decision` | Persetujuan RT lalu RW untuk mutasi |
| `PATCH` | `/residents/{id}` | Mengubah profil warga tanpa mengubah NIK |
| `DELETE` | `/residents/{id}` | Menonaktifkan dan mengarsipkan warga |
| `POST` | `/invoices` | Membuat tagihan dan rincian kategori |
| `POST` | `/billing-periods` | Membuat dan langsung menerbitkan periode tagihan |
| `POST` | `/invoices/generate` | Membuat tagihan massal dari aturan aktif untuk keluarga dalam cakupan akun |
| `POST` | `/fee-categories` | Membuat kategori iuran sesuai izin `kategori_iuran.create` |
| `PATCH` | `/fee-categories/{id}` | Mengubah nama, jenis, dan deskripsi kategori |
| `DELETE` | `/fee-categories/{id}` | Menonaktifkan kategori iuran sesuai organisasi |
| `POST` | `/fee-rules` | Membuat aturan tarif sesuai kategori dan wilayah yang dapat dikelola |
| `PATCH` | `/fee-rules/{id}` | Mengubah nominal dan/atau tanggal jatuh tempo aturan |
| `DELETE` | `/fee-rules/{id}` | Menonaktifkan aturan tarif dalam cakupan organisasi/wilayah |
| `PATCH` | `/invoices/{id}` | Mengubah tagihan yang belum memiliki riwayat pembayaran |
| `DELETE` | `/invoices/{id}` | Membatalkan tagihan tanpa menghapus riwayat |
| `POST` | `/payments` | Mencatat pembayaran tagihan milik wilayah/keluarga yang dapat diakses |
| `POST` | `/payments/{id}/decision` | Memverifikasi atau menolak pembayaran |
| `GET` | `/payments/{id}/receipt` | Mengambil kuitansi pembayaran terverifikasi sesuai izin dan wilayah |
| `POST` | `/cash-transactions` | Mencatat transaksi kas sesuai izin laporan keuangan |
| `POST` | `/announcements` | Membuat draf atau menerbitkan pengumuman |
| `PATCH` | `/announcements/{id}` | Mengubah pengumuman sesuai wilayah |
| `DELETE` | `/announcements/{id}` | Mengarsipkan pengumuman |
| `POST` | `/activities` | Membuat kegiatan |
| `PATCH` | `/activities/{id}` | Mengubah kegiatan sesuai wilayah |
| `DELETE` | `/activities/{id}` | Mengarsipkan kegiatan |
| `POST` | `/activities/{id}/attendance` | Menyimpan konfirmasi kehadiran warga untuk kegiatan |
| `POST` | `/surveys/{id}/responses` | Menyimpan atau memperbarui jawaban survei warga |
| `POST` | `/complaints` | Mengirim pengaduan milik warga yang terhubung ke akun |
| `POST` | `/complaints/{id}/decision` | Memperbarui status dan tanggapan pengaduan sesuai wilayah |
| `GET` | `/dashboard/summary` | Ringkasan beranda dan aktivitas; `?periodId={id}` memilih periode tagihan terbit, tanpa parameter memakai periode berjalan |
| `GET` | `/reports/cash-flow` | Arus kas enam bulan terakhir; akses terbatas tidak menerima data agregat |
| `GET` | `/announcements` | Pengumuman sesuai wilayah |
| `GET` | `/notifications` | Notifikasi pengguna dan jumlah belum dibaca |
| `POST` | `/notifications/{id}/read` | Menandai notifikasi milik pengguna sebagai dibaca |
| `POST` | `/notifications/read-all` | Menandai semua notifikasi milik pengguna sebagai dibaca |
| `GET` | `/resources/warga` | Data warga (tanpa NIK/No. KK); filter opsional `rt`, `rw`, `address`, `status`, `gender` |
| `GET` | `/resources/keluarga` | Data keluarga (tanpa No. KK); filter opsional `rt`, `rw`, `address`, `housingType` |
| `GET` | `/resources/mutasi` | Riwayat mutasi warga |
| `GET` | `/resources/kategori-iuran` | Kategori iuran |
| `GET` | `/resources/kategori-pengeluaran` | Kategori pengeluaran kas |
| `GET` | `/resources/organisasi` | Pilihan organisasi yang dapat dikelola |
| `GET` | `/resources/periode-tagihan` | Periode tagihan yang tersedia |
| `GET` | `/resources/tagihan` | Tagihan dan status pembayaran |
| `GET` | `/resources/pembayaran` | Pembayaran dan status verifikasi |
| `GET` | `/resources/transaksi-kas` | Transaksi kas |
| `GET` | `/resources/jenis-surat` | Jenis surat aktif untuk pengajuan |
| `GET` | `/resources/pengajuan-surat` | Pengajuan dan status surat |
| `GET` | `/resources/notifications` | Riwayat notifikasi milik pengguna aktif |
| `GET` | `/resources/survei` | Survei dan jumlah jawaban |
| `GET` | `/resources/kegiatan` | Agenda kegiatan warga |
| `GET` | `/resources/pengaduan` | Laporan/keluhan |
| `GET` | `/resources/kontak-darurat` | Direktori layanan darurat aktif |
| `GET` | `/resources/pengguna` | Akun dan peran aktif |
| `GET` | `/resources/peran` | Daftar peran |
| `GET` | `/resources/audit-log` | Riwayat aktivitas sesuai izin |
| `GET` | `/resources/sesi` | Sesi/perangkat milik pengguna aktif |
| `GET` | `/resources/wilayah` | Struktur RT/RW sesuai wilayah |
| `GET` | `/resources/pengaturan` | Pengaturan organisasi sesuai izin |
| `GET` | `/resources/cadangan-data` | Metadata riwayat backup (tanpa path privat) |
| `GET` | `/backups/schedule` | Jadwal backup penuh (Super Admin) |
| `PUT` | `/backups/schedule` | Menyimpan jadwal backup (Super Admin) |
| `GET` | `/backups` | Daftar file backup terenkripsi yang tersedia (Super Admin) |
| `POST` | `/backups` | Membuat backup penuh terenkripsi (Super Admin) |
| `GET` | `/backups/{id}/download` | Mengunduh file backup terenkripsi (Super Admin) |
| `POST` | `/backups/{id}/restore` | Memulihkan database dari backup (Super Admin) |

### Pemulihan kata sandi

Permintaan reset memakai `POST /auth/password-reset/request` dengan `identity` berisi email atau nomor telepon terdaftar, serta `channel` bernilai `email` atau `whatsapp`. Respons sukses selalu generik untuk mencegah enumerasi akun. Tautan berlaku 30 menit, hanya dapat digunakan sekali, dan dibatalkan bila diminta tautan baru.

```json
{
  "identity": "warga@example.id",
  "channel": "email"
}
```

Setelah pengguna membuka tautan dan memilih kata sandi baru, web mengirim `POST /auth/password-reset/complete` dengan `token` dari tautan dan `newPassword`. Kata sandi minimal 8 karakter. Keberhasilan mengganti kata sandi mencabut semua sesi akun. Pengiriman perlu dikonfigurasi melalui SMTP atau WhatsApp Cloud API di `backend/.env`; lihat [`backend/README.md`](../../backend/README.md#pengiriman-tautan-lupa-kata-sandi).

Contoh pencarian dan pagination:

```http
GET /api/v1/resources/warga?search=Rina&limit=20&offset=0
Authorization: Bearer <accessToken>
```

Pendaftaran menerima `name`, `email` (opsional jika telepon tersedia), `phone`, dan `password` minimal 8 karakter. Akun disimpan dalam status menunggu verifikasi tanpa peran maupun sesi. Admin, Ketua RW, atau Ketua RT dapat melihat pendaftaran yang teleponnya cocok dengan data warga aktif di wilayahnya dan menyetujui akun sebagai Warga. Akun dengan nomor telepon yang belum tercatat pada data warga tidak dapat disetujui.

Pengajuan surat menerima `jenisSuratId` dan `keperluan`; warga hanya dapat melihat pengajuan miliknya. Keputusan menerima `keputusan` (`setuju`/`tolak`) dan `catatan` opsional. Ketua RT memutuskan tahap pertama; persetujuan diteruskan ke Admin RW/Ketua RW, dan surat baru diterbitkan pada tahap RW. Penolakan pada tahap mana pun menutup pengajuan. Profil menerima `name`, `email`, dan `phone`; penggantian kata sandi menerima `currentPassword` dan `newPassword`.

Penulisan data memerlukan izin modul/aksi pada `peran_izin_akses` dan selalu dibatasi pada organisasi serta wilayah penugasan. Super Admin tanpa organisasi aktif harus mengirim `organizationId`. Pembuatan keluarga menerima `rtId`, `familyNumber` (16 digit), `address` (nama jalan/gang), `houseNumber`, `kelurahan`, `kecamatan`, `city`, `postalCode`, dan `housingType`; Nomor KK yang sudah terdaftar ditolak. Perubahan keluarga menerima field alamat yang sama; `rtId` dapat dipakai untuk memindahkan keluarga ke RT lain yang diizinkan. RW/RT dibuat melalui `/regions/rw` dan `/regions/rt`; kedua endpoint hanya dapat digunakan Super Admin/Admin RW, dan nomor harus unik di dalam organisasi/RW. Pembuatan warga menerima `familyNumber` (16 digit, harus cocok dengan keluarga yang ada dalam wilayah akun) atau `familyId` untuk klien lama, `nik` (16 digit dan unik), `name`, `sex` (`L`/`P`), serta data profil opsional. NIK tidak dikembalikan oleh resource dan tidak dicatat dalam audit.

Pengajuan mutasi menerima `residentId`, `type` (`pindah_masuk`, `pindah_keluar`, `lahir`, `meninggal`, atau `perubahan_status`), `effectiveDate`, serta `originDestination` dan `note` opsional. Mutasi dibuat dengan status `menunggu_rt`; persetujuan Ketua RT meneruskannya ke Ketua RW. Status warga untuk mutasi pindah keluar/meninggal hanya diperbarui setelah persetujuan RW. Keputusan menerima `keputusan` (`setuju`/`tolak`), `catatan` opsional, dan `organizationId` bila diperlukan. Endpoint pembuatan memerlukan `mutasi_warga.create`; keputusan memerlukan `mutasi_warga.approve`.

Pembuatan tagihan menerima `familyId`, `periodId`, `categoryId`, `amount`, `dueDate` (`YYYY-MM-DD`), dan `description`; periode harus berstatus `terbit`. Keputusan pembayaran menerima `keputusan` (`setuju`/`tolak`) dan `catatan`; keputusan setuju memperbarui total pembayaran tagihan dan kas masuk dalam satu transaksi. Pengumuman menerima `title`, `body`, `rtId` opsional, `publishAt`, dan `expiresAt`; kegiatan menerima `title`, `description`, `type`, `startAt`, `endAt`, `location`, dan `rtId`. Waktu menerima `YYYY-MM-DD HH:MM[:SS]`.

Periode tagihan menerima `name`, `startDate`, dan `endDate` (`YYYY-MM-DD`); periode baru langsung berstatus `terbit`. Generate tagihan menerima `periodId` dan `dueDate`; server memilih aturan aktif yang cocok dengan masa berlaku, wilayah RT, jenis hunian, dan siklus, memilih satu aturan paling spesifik per kategori, melewati keluarga yang sudah memiliki tagihan pada periode tersebut, dan membatasi satu permintaan maksimal 5.000 keluarga. Respons berisi jumlah `created` dan `skipped`.

Kategori iuran menerima `name`, `type` (`wajib`/`sukarela`), dan `description` opsional. Aturan tarif menerima `categoryId`, `amount`, `cycle` (`bulanan`/`tahunan`/`sekali`), `dueDay` (1–28), `startsAt`, `endsAt` opsional, `housingType` opsional, `rtId` opsional, serta `installments` boolean. Kategori dan aturan dinonaktifkan secara non-destruktif melalui `DELETE`; tagihan/rincian historis tidak diubah. Pembuatan kategori/aturan memerlukan `kategori_iuran.create`, penonaktifan memerlukan `kategori_iuran.delete`, dan pembuatan/periode/tagihan memerlukan `tagihan.create`. Super Admin tanpa organisasi aktif mengirim `organizationId`.

Perubahan kategori menerima nama, jenis, dan deskripsi baru serta memerlukan `kategori_iuran.update`. Perubahan aturan menerima `amount` dan/atau `dueDay` saja, memerlukan `kategori_iuran.update`, dan tetap dibatasi pada cakupan wilayah aturan. Untuk `PATCH`/`DELETE`, Super Admin tanpa organisasi aktif mengirim `organizationId` sebagai query parameter.

Pembuatan pembayaran menerima `invoiceId`, `amount`, `method` (`qris`, `transfer`, atau `tunai`), dan `reference` opsional; referensi wajib untuk transfer. Pembayaran QRIS/transfer menunggu verifikasi. Pembayaran tunai langsung diverifikasi hanya jika akun juga memiliki izin `pembayaran.update`. Pembayaran warga dibatasi pada tagihan keluarganya. Pemasukan/pengeluaran kas menerima `type`, `amount`, `date`, dan `description`; pengeluaran juga memerlukan `categoryId`. Arus kas laporan hanya tersedia bagi akses keuangan yang tidak terbatas.

Pembayaran yang baru terverifikasi menerbitkan nomor kuitansi di dalam transaksi verifikasi. `GET /payments/{id}/receipt` hanya mengembalikan data kuitansi jika pembayaran sudah terverifikasi dan akun berhak melihat pembayaran tersebut.

Pengaduan dibuat dengan `category` (`kehilangan`, `keamanan`, `fasilitas_rusak`, `kebersihan`, atau `lainnya`), `title`, `description`, dan `private` (boolean). Akun harus terhubung dengan data warga aktif. Keputusan persetujuan menerima `status` (`setuju`/`tolak`) dan `response` opsional: Ketua RT meneruskan pengaduan ke RW, lalu persetujuan RW menempatkannya ke `diproses`. Setelah disetujui RW, tindak lanjut menerima `status` (`selesai` atau `ditolak`) dan `response` opsional. Pengaduan dan tanggapan dibatasi menurut organisasi/wilayah serta memerlukan izin `pengaduan.update`. Daftar pengaduan untuk akses terbatas hanya menampilkan milik warga tersebut; daftar pengurus mengikuti wilayah penugasan.

Konfirmasi kehadiran kegiatan menerima `status` (`akan_hadir` atau `tidak_hadir`) dan hanya dapat dibuat untuk warga yang tertaut ke akun, pada kegiatan global atau wilayah warga tersebut. Satu konfirmasi per warga/kegiatan dapat diperbarui.

Jawaban survei menerima `rating` (1–5) dan `comment` opsional. Survei harus sedang aktif dan akun harus tertaut ke warga pada organisasi tersebut. Jawaban sebelumnya milik warga yang sama diperbarui; data jawaban individual tidak ditampilkan melalui resource survei.

Penolakan pendaftaran hanya dapat dilakukan pengurus yang berwenang pada organisasi/wilayah yang sama; akun ditandai nonaktif. Perubahan penugasan tidak dapat dilakukan pada akun sendiri. Admin RW tidak dapat menetapkan Super Admin/Admin RW, dan hanya Super Admin yang dapat menetapkan Super Admin atau mengelola akun lintas organisasi. Pencabutan sesi hanya berlaku untuk sesi lain milik pengguna yang sedang masuk; sesi aktif harus diakhiri melalui logout.

Keluarga yang masih memiliki warga/tagihan tidak dapat dihapus. Warga diarsipkan (bukan dihapus permanen), sedangkan tagihan dibatalkan dan hanya dapat dibatalkan bila belum memiliki pembayaran. Pengumuman/kegiatan menggunakan soft delete. Setiap perubahan bisnis ditulis ke audit log dalam transaksi yang sama.

Setiap resource memiliki izin, batas organisasi/wilayah, dan bentuk data khusus di backend. Akses terbatas yang tidak memiliki filter aman akan mendapat `403 restricted_resource`, bukan daftar global. Ekspor laporan desktop/web mengambil halaman resource `transaksi-kas`, `tagihan`, dan `pembayaran` dengan izin serta batas akses yang sama.

Ekspor CSV web menggunakan resource yang tersedia pada izin akun aktif sehingga filter organisasi, RT/RW, dan akses terbatas tetap diperiksa di server. Backup database penuh, unduhan backup, jadwal, dan pemulihan hanya tersedia untuk `super_admin`. Body `PUT /backups/schedule` berisi `enabled` (boolean), `frequency` (`harian` atau `mingguan`), `time` (`HH:MM`), dan `weekday` (1=Senin sampai 7=Minggu; digunakan untuk jadwal mingguan). Body `POST /backups/{id}/restore` harus menyertakan `confirmation: "PULIHKAN DATABASE"`. Pemulihan mengganti seluruh data tabel aplikasi; UI meminta konfirmasi dan server membuat backup pengaman sebelum melanjutkan. Host harus menjalankan `backend/scripts/run-scheduled-backup.php` setiap menit agar jadwal diproses.
