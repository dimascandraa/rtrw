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
npm install
npm run android:sync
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
npm run android:run
```

Perintah ini membangun aplikasi, menginstalnya ke emulator/perangkat yang
terhubung, lalu membukanya. Untuk memeriksa perangkat yang terdeteksi:

```powershell
& "$env:ANDROID_HOME\platform-tools\adb.exe" devices -l
```

Pada HP fisik, aktifkan **Developer options** dan **USB debugging**, sambungkan
HP ke komputer, lalu jalankan `npm run android:run`.

### 5. Coba demo

Di halaman login aplikasi, tekan **Buka demo offline** untuk membuka dashboard
dengan data contoh. Demo ini tidak memerlukan backend atau database.

## Menjalankan melalui Android Studio

Dari folder `mobile`, jalankan:

```powershell
npm run android:open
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

## Backend

Mode demo offline dapat digunakan tanpa server. Login ke backend dari aplikasi
native belum dikonfigurasi: web saat ini menggunakan URL API relatif dan cookie
sesi same-origin. Integrasi native memerlukan URL backend HTTPS serta dukungan
autentikasi/CORS yang sesuai di backend.
