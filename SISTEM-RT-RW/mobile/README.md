# Aplikasi Mobile Ionic

Aplikasi Android ini memakai **Capacitor** sebagai runtime native dan memuat UI
responsif dari folder `../web`. Proyek ini **tidak memakai Cordova**. Folder
`capacitor-cordova-android-plugins` yang mungkin terlihat pada proyek Android
adalah bagian kompatibilitas yang dibuat oleh Capacitor, bukan berarti aplikasi
ini dijalankan dengan Cordova.

## Persyaratan

- Node.js dan npm
- Android Studio
- JDK 17 atau lebih baru
- Android SDK: Android SDK Platform 35, Android SDK Build-Tools, Platform-Tools,
  dan Android Emulator

Pada komputer pengembang proyek ini, Android SDK dan emulator sudah tersedia di
`%LOCALAPPDATA%\Android\Sdk`, dengan AVD `Medium_Phone_API_37.0`. Jadi tidak
perlu menginstal emulator lagi di komputer tersebut. Di komputer baru, pasang
Android Studio dan komponen SDK di atas melalui **Tools > SDK Manager**; buat
AVD melalui **Tools > Device Manager** jika belum ada emulator.

## Menjalankan di Windows

### 1. Buka PowerShell dan siapkan Android SDK

```powershell
$env:ANDROID_HOME = "$env:LOCALAPPDATA\Android\Sdk"
$env:ANDROID_SDK_ROOT = $env:ANDROID_HOME
```

Jika Android SDK berada di lokasi lain, ganti nilai `ANDROID_HOME` dengan path
SDK tersebut. Perintah ini berlaku untuk jendela PowerShell saat ini.

### 2. Pasang dependensi dan sinkronkan UI web

Jalankan dari folder `mobile`:

```powershell
Set-Location "C:\semester 3\rtrw\rtrw\SISTEM-RT-RW\mobile"
npm.cmd install
npm.cmd run android:sync
```

`android:sync` menyalin UI dari `web` ke proyek Android. Jalankan lagi setiap
kali file web berubah.

### 3. Nyalakan emulator

Lihat nama AVD yang tersedia:

```powershell
& "$env:ANDROID_HOME\emulator\emulator.exe" -list-avds
```

Pada komputer pengembang proyek ini, jalankan:

```powershell
& "$env:ANDROID_HOME\emulator\emulator.exe" -avd "Medium_Phone_API_37.0"
```

Biarkan jendela emulator terbuka dan tunggu sampai layar Android selesai boot.
Jika menggunakan AVD lain, ganti namanya dengan hasil `-list-avds`.

### 4. Instal dan buka aplikasi

Di PowerShell yang berada di folder `mobile` dan memiliki variabel SDK di
langkah 1:

```powershell
npm.cmd run android:run
```

Perintah ini membangun aplikasi, menginstalnya ke emulator/perangkat yang
terhubung, lalu membukanya. Untuk memeriksa perangkat yang terdeteksi:

```powershell
& "$env:ANDROID_HOME\platform-tools\adb.exe" devices -l
```

Pada HP fisik, aktifkan **Developer options** dan **USB debugging**, sambungkan
HP ke komputer, lalu jalankan `npm.cmd run android:run`.

### 5. Coba demo

Di halaman login aplikasi, tekan **Buka demo offline** untuk membuka dashboard
dengan data contoh. Demo ini tidak memerlukan backend atau database.

## Menjalankan melalui Android Studio

Dari folder `mobile`, jalankan:

```powershell
npm.cmd run android:open
```

Pilih emulator/perangkat di Android Studio, lalu tekan **Run**. Pastikan emulator
sudah dinyalakan dan Android SDK sudah dikonfigurasi.

## Memasang APK yang sudah dibangun

APK debug tersedia di:

```text
android/app/build/outputs/apk/debug/app-debug.apk
```

Untuk memasangnya melalui PowerShell:

```powershell
$adb = "$env:ANDROID_HOME\platform-tools\adb.exe"
& $adb install -r ".\android\app\build\outputs\apk\debug\app-debug.apk"
& $adb shell am start -n "id.rtrw.mobile/.MainActivity"
```

## Backend dan autentikasi

Aplikasi Mobile memakai UI yang sama dengan Web, tetapi mengirim permintaan ke
Backend REST API yang sama melalui HTTPS. Setelah membuka aplikasi, isi
**Alamat server** pada bagian **Koneksi aplikasi Mobile** di halaman login,
misalnya `https://rtrw.contoh.id`. Isi origin server saja, tanpa `/api/v1`,
path, atau garis miring di akhir.

Backend harus mengizinkan origin WebView Android pada `APP_CORS_ALLOWED_ORIGINS`
di `backend/.env`. Origin bawaan Capacitor Android biasanya
`https://localhost`; cocokkan dengan header `Origin` yang digunakan build
aplikasi dan cantumkan tepat, tanpa wildcard. Setelah mengubah `.env`, muat
ulang layanan backend. Lihat
[`../backend/README.md`](../backend/README.md) dan
[`../documentation/API/README.md`](../documentation/API/README.md).

Login Mobile mengirim `client: "mobile"` dan memakai bearer token dari API.
Token hanya disimpan di memori aplikasi, tidak di `localStorage` maupun log;
pengguna perlu login kembali setelah aplikasi ditutup atau dimulai ulang.
Alamat backend disimpan secara lokal pada perangkat. Web tetap menggunakan
cookie sesi same-origin, sedangkan Desktop Electron tetap memuat Web dari URL
server. Ketiganya memakai satu Backend REST API dan satu database.

HTTPS dengan sertifikat yang dipercaya perangkat wajib digunakan di luar
pengembangan lokal. Jangan gunakan server PHP bawaan atau HTTP untuk data warga
produksi. Tombol **Buka demo offline** hanya menampilkan data contoh dan tidak
menguji koneksi maupun menulis ke database.

### Uji integrasi Mobile

Uji kontrak klien API dengan mock lokal dari folder `mobile`:

```powershell
node --test tests/api.test.cjs
```

Uji ini memeriksa autentikasi/token, CORS mode request, dan perilaku Web
same-origin; uji Android nyata dengan backend HTTPS tetap diperlukan.

1. Pastikan `GET https://alamat-server/api/v1/health` berhasil dan konfigurasi
   CORS backend mengizinkan origin Android.
2. Bangun/sinkronkan aplikasi dan isi alamat HTTPS backend pada halaman login.
3. Login menggunakan akun uji yang sudah aktif, lalu periksa dashboard dan
   setidaknya satu resource sesuai izin akun.
4. Logout, tutup lalu buka ulang aplikasi, dan pastikan login diminta kembali.
5. Uji akun tanpa izin untuk memastikan backend tetap menolak akses; menyembunyikan
   menu di aplikasi bukan pengganti pemeriksaan izin server.

Jika koneksi gagal, periksa URL, sertifikat TLS, nilai CORS, status API/database,
dan log backend. Jangan menaruh token, kata sandi, atau data pribadi pada
laporan kendala.
