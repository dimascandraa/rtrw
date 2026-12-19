# SISTEM INFORMASI RT/RW

Platform Sistem Informasi RT/RW dengan tiga aplikasi: Web, Mobile, dan Desktop, menggunakan satu Backend REST API dan satu database MySQL.

## 1. Arsitektur Proyek

```text
Web (HTML, CSS, JavaScript) ─────┐
Mobile (Ionic + Capacitor) ──────┼── Backend REST API (PHP Native) ── MySQL
Desktop (Electron + Web) ─────────┘
```

- Backend: PHP Native
- Web: HTML, CSS, JavaScript
- Mobile: Ionic + Capacitor (Android)
- Desktop: Electron (memuat aplikasi Web)
- Database: MySQL
- Komunikasi: REST API dengan JSON

**Ketentuan:** Tidak menggunakan framework. Library diperbolehkan sesuai persetujuan tim dan dosen.
Desktop saat ini menggunakan Electron; implementasi Java Swing lama tetap tersedia sebagai referensi.

## 2. Struktur Repository

```text
SISTEM-RT-RW/
├── backend/
├── web/
├── mobile/
├── desktop/
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── migrations/
├── documentation/
│   ├── ERD/
│   ├── API/
│   ├── UI-UX/
│   └── laporan/
└── README.md
```

Aplikasi mobile membungkus UI responsif dari folder `web` menggunakan
Capacitor. Panduan instalasi dan sinkronisasi Android tersedia di
[`SISTEM-RT-RW/mobile/README.md`](./SISTEM-RT-RW/mobile/README.md).

Paket panduan admin, pelatihan/serah-terima, dan monitoring awal tersedia di
[`SISTEM-RT-RW/documentation/OPERASIONAL/`](./SISTEM-RT-RW/documentation/OPERASIONAL/).

## 3. Anggota Tim

| Nama | Tanggung Jawab |
|---|---|
| Dimas | Koordinator proyek, Backend |
| Rida' | Backend dan integrasi |
| Fachry | Web |
| Aulia | Mobile |
| Fauzan | Mobile |
| Nando | UI/UX dan testing |
| Linda | Database |
| Alam | UI/UX |
| Umam | Desktop |
| Dias | Web dan testing |
| Taufik | Desktop |

## 4. Cara Menjalankan Aplikasi

Jalankan perintah dari folder `SISTEM-RT-RW` (folder induk aplikasi), bukan dari folder repository paling luar.

### Persiapan backend dan database

Persyaratan:

- PHP 8.0 atau lebih baru dengan ekstensi `pdo_mysql`.
- MySQL atau MariaDB.
- Node.js 22 atau lebih baru untuk Desktop Electron.
- JDK 11 atau lebih baru hanya jika menjalankan Desktop Java Swing lama.
- Android Studio untuk Mobile.

1. Buat database dan pengguna MySQL.
2. Salin file konfigurasi backend:

   ```powershell
   Copy-Item backend\.env.example backend\.env
   ```

3. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASSWORD` pada `backend\.env`.
4. Impor `database\migrations\schema.sql`, lalu `database\migrations\seed.sql` melalui MySQL CLI, phpMyAdmin, atau MySQL Workbench.
5. Aktifkan ekstensi `pdo_mysql` pada konfigurasi PHP jika belum aktif.

Akun contoh setelah seed:

```text
Email: adminrw@contoh.test
Kata sandi: Password123
```

### Menjalankan Web

```powershell
cd D:\Dimas\Kuliah\Semester 5\Pemrograman Berbasis Platform\rtrw\SISTEM-RT-RW
php -S 127.0.0.1:8000 -t web backend\public\router.php
```

Buka <http://127.0.0.1:8000/>. Jangan membuka `web\index.html` langsung melalui `file://` karena halaman memerlukan sesi dan panggilan API melalui backend.

Berhenti menjalankan server dengan menekan `Ctrl+C` pada terminal.

### Akses Web dari jaringan lokal

Agar perangkat lain di jaringan Wi-Fi/LAN yang sama dapat membuka Web, jalankan server pada komputer host dari folder `SISTEM-RT-RW` dengan bind ke semua antarmuka jaringan:

```powershell
php -S 0.0.0.0:8000 -t web backend\public\router.php
```

Cari alamat IPv4 komputer host dengan perintah `ipconfig` dan gunakan alamat adapter jaringan yang aktif (bukan `127.0.0.1`). Dari perangkat lain yang terhubung ke jaringan yang sama, buka:

```text
http://ALAMAT-IP-HOST:8000/
```

Contoh: `http://192.168.1.25:8000/`. Jika tidak dapat terhubung, izinkan koneksi masuk untuk PHP pada port TCP 8000 di Windows Firewall, khusus jaringan **Private**; jangan mematikan firewall. Pastikan PHP, MySQL, dan komputer host tetap berjalan. Server PHP bawaan ini ditujukan untuk pengembangan di jaringan tepercaya saja: jangan teruskan port ke internet atau gunakan untuk produksi. HTTP juga tidak mengenkripsi kata sandi maupun data.

### Menjalankan Desktop Electron

Pastikan MySQL berjalan dan konfigurasi database di `backend\.env` sudah benar. Buka terminal PowerShell pertama, lalu jalankan Web dan backend dari lokasi proyek:

```powershell
Set-Location -LiteralPath 'C:\TicTacToe\rtrw\SISTEM-RT-RW'
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8000 -t web backend\public\router.php
```

Biarkan terminal ini tetap terbuka. Perintah di atas menggunakan PHP dari XAMPP karena perintah `php` mungkin belum tersedia di `PATH`. Jika XAMPP/PHP dipasang di lokasi lain, sesuaikan path ke `php.exe`.

Buka terminal PowerShell kedua untuk Electron:

```powershell
Set-Location -LiteralPath 'C:\TicTacToe\rtrw\SISTEM-RT-RW\desktop\electron'
npm.cmd install
npm.cmd start
```

`npm.cmd install` hanya perlu dijalankan pertama kali atau setelah dependensi berubah. `npm.cmd start` membuka Electron yang secara default memuat Web dari `http://127.0.0.1:8000/`. Jika PowerShell memblokir `npm.ps1`, gunakan `npm.cmd`; tidak perlu mengubah Execution Policy.

Untuk memakai server Web lain, gunakan HTTPS:

```powershell
npm.cmd start -- --url=https://alamat-web-anda/
```

Electron menolak HTTP untuk server di luar komputer ini; gunakan HTTPS dengan sertifikat tepercaya. Panduan lebih lengkap tersedia di [`desktop/README.md`](SISTEM-RT-RW/desktop/README.md) dan [`desktop/electron/README.md`](SISTEM-RT-RW/desktop/electron/README.md).

### Menjalankan Desktop Java Swing lama (opsional)

Pastikan backend sudah berjalan di `http://127.0.0.1:8000`. Source Java dan skrip build tersedia di folder `desktop`:

```powershell
Set-Location -LiteralPath 'C:\path\to\SISTEM-RT-RW\desktop'
.\build.bat
java -jar out\rtrw-desktop.jar
```

Alamat backend Desktop diatur pada `desktop\config.properties`:

```properties
api.base.url=http://127.0.0.1:8000
```

Panduan pengujian API tiruan dan konfigurasi desktop selengkapnya ada di [`desktop/README.md`](./SISTEM-RT-RW/desktop/README.md).

### Menjalankan Mobile

Folder `mobile` berisi Android Capacitor yang membungkus UI responsif Web.
Build dan jalankan dari folder `SISTEM-RT-RW\mobile`:

```powershell
Set-Location -LiteralPath 'C:\path\to\SISTEM-RT-RW\mobile'
$env:ANDROID_HOME = "$env:LOCALAPPDATA\Android\Sdk"
$env:ANDROID_SDK_ROOT = $env:ANDROID_HOME
npm.cmd install
npm.cmd run android:sync
npm.cmd run android:run
```

Pastikan Android Studio, Android SDK, JDK 17+, emulator/perangkat, dan backend
HTTPS sudah tersedia. Setelah aplikasi terbuka, masukkan URL origin backend
(contoh `https://rtrw.contoh.id`) pada **Koneksi aplikasi Mobile**. Atur
`APP_CORS_ALLOWED_ORIGINS` di `backend\.env` agar memuat origin WebView Android
yang tepat (umumnya `https://localhost`, tanpa wildcard). Detail dan batas
penggunaan tersedia di [`SISTEM-RT-RW/mobile/README.md`](./SISTEM-RT-RW/mobile/README.md).

## 5. Penggunaan GitHub Bersama

Gunakan satu repository utama bernama `SISTEM-RT-RW`.

Repository disarankan menggunakan pengaturan **Private** selama proyek masih dikembangkan. Undang seluruh anggota sebagai collaborator.

### Strategi Branch

```text
main
└── develop
    ├── feature/backend-login
    ├── feature/backend-resident-api
    ├── feature/web-dashboard
    ├── feature/mobile-login
    ├── feature/desktop-dashboard
    └── fix/payment-validation
```

Ketentuan branch:

- `main`: versi stabil dan siap rilis.
- `develop`: gabungan fitur yang sedang dikembangkan dan diuji.
- `feature/nama-fitur`: pengembangan fitur baru.
- `fix/nama-perbaikan`: perbaikan bug.

Jangan mengerjakan fitur langsung di branch `main` atau `develop`.

### Alur Kerja Anggota

1. Clone repository.
2. Ambil perubahan terbaru dari `develop`.
3. Buat branch fitur masing-masing.
4. Kerjakan fitur.
5. Uji aplikasi.
6. Commit perubahan.
7. Push branch ke GitHub.
8. Buat Pull Request menuju `develop`.
9. Minta anggota lain melakukan review.
10. Merge setelah disetujui.

### Perintah Git

**A. Clone repository**

```bash
git clone https://github.com/USERNAME/SISTEM-RT-RW.git
cd SISTEM-RT-RW
```

**B. Ambil perubahan terbaru**

```bash
git switch develop
git pull origin develop
```

**C. Buat branch fitur**

```bash
git switch -c feature/backend-login
```

**D. Commit pekerjaan**

```bash
git add .
git commit -m "feat(backend): add login API"
```

**E. Push ke GitHub**

```bash
git push -u origin feature/backend-login
```

Selanjutnya buka GitHub dan buat Pull Request menuju branch `develop`.

**F. Setelah Pull Request di-merge**

```bash
git switch develop
git pull origin develop
```

### Standar Commit

Gunakan format:

`jenis(area): ringkasan perubahan`

| Jenis | Fungsi |
|---|---|
| feat | Menambahkan fitur |
| fix | Memperbaiki bug |
| docs | Mengubah dokumentasi |
| style | Mengubah tampilan |
| refactor | Merapikan kode |
| test | Menambahkan pengujian |

Contoh:

```bash
git commit -m "feat(web): add resident dashboard"
git commit -m "fix(api): validate payment amount"
git commit -m "docs: update database documentation"
```

### Aturan Pull Request

Setiap Pull Request harus menjelaskan:

- Tujuan perubahan.
- Fitur yang dikerjakan.
- Folder atau file yang diubah.
- Cara menguji fitur.
- Screenshot jika ada perubahan UI.
- Perubahan database atau API jika ada.

Minimal satu anggota lain melakukan review sebelum merge.

## 6. Mengatasi Merge Conflict

Jika terjadi konflik:

1. Jangan langsung menghapus perubahan anggota lain.
2. Ambil perubahan terbaru dari `develop`.
3. Gabungkan perubahan tersebut ke branch fitur.
4. Selesaikan konflik bersama pemilik kode.
5. Jalankan pengujian ulang.
6. Commit dan push hasilnya.

Contoh:

```bash
git switch feature/backend-login
git fetch origin
git merge origin/develop
```

Setelah konflik diselesaikan:

```bash
git add .
git commit -m "fix: resolve merge conflict"
git push
```

Jangan menggunakan `git push --force` pada branch bersama atau branch utama.

## 7. File yang Tidak Boleh Diunggah

Buat `.gitignore` pada folder utama.

```gitignore
.env
.env.*
!.env.example
*.pem
*.key
*.log

.vscode/
.idea/
.DS_Store
Thumbs.db

vendor/
.gradle/
**/build/
local.properties
*.class
out/
target/
```

Jangan mengunggah:

- Password database.
- Token API.
- Private key.
- Data pribadi warga asli.
- Backup database produksi.
- File konfigurasi yang berisi kredensial.

Gunakan data dummy untuk pengembangan dan demo.

## 8. Aturan Integrasi Aplikasi

1. Semua aplikasi menggunakan satu Backend API.
2. Backend menjadi satu-satunya pihak yang mengakses MySQL.
3. Web, Mobile, dan Desktop berkomunikasi menggunakan JSON.
4. Perubahan API wajib diinformasikan kepada anggota lain.
5. Perubahan struktur database harus dikoordinasikan dengan PIC Database dan Backend.
6. Dokumentasikan endpoint di `documentation/API/`.

Contoh endpoint:

```text
POST /api/login
GET  /api/residents
POST /api/residents
GET  /api/invoices
POST /api/payments
POST /api/payments/verify
GET  /api/announcements
GET  /api/reports
```

## 9. Kesepakatan Kerja Tim

- Satu repository untuk seluruh aplikasi.
- Setiap anggota memiliki tanggung jawab utama.
- Komunikasikan perubahan pada file yang dikerjakan bersama.
- Pull perubahan terbaru sebelum mulai bekerja.
- Jangan langsung merge ke `main`.
- Lakukan review kode sebelum merge.
- Gunakan data dummy, bukan data pribadi warga asli.
- Dokumentasikan perubahan fitur, API, dan database.

**Tujuan utama:** menjaga agar seluruh anggota dapat bekerja secara bersamaan tanpa merusak pekerjaan anggota lainnya, serta memastikan aplikasi Web, Mobile, dan Desktop terintegrasi dalam satu platform.

## 10. Fitur Web yang Tersedia

- Warga dapat mendaftar; akun baru menunggu persetujuan admin, Ketua RW, atau Ketua RT dan hanya diaktifkan dengan peran Warga.
- Warga dapat mengajukan surat dan melihat status pengajuannya. Pengurus dapat memproses surat sesuai wilayah.
- Menu **Akun** menyediakan perubahan profil dan kata sandi. Perubahan peran tetap dikelola pengurus.
- Fitur **Laporan PDF/Excel** mengunduh workbook Excel untuk kas, tagihan, dan pembayaran; pilihan PDF menggunakan dialog cetak browser (**Simpan sebagai PDF**).

Detail endpoint dan validasi tersedia di `SISTEM-RT-RW\documentation\API\README.md`. Registrasi perlu memakai nomor telepon yang tercatat pada data warga agar pengurus dapat menghubungkan serta menyetujui akun.