# Aplikasi Desktop Electron

Aplikasi desktop ini menggunakan Electron untuk membuka aplikasi web RT/RW yang sama. HTML, CSS, JavaScript, autentikasi, dan alur API tidak diduplikasi; perubahan pada web akan tampil di desktop selama memakai URL web yang sama.

## Persyaratan

- Node.js 22 atau lebih baru.
- Backend PHP dan database berjalan, sesuai panduan di [`backend/README.md`](../../backend/README.md).

## Menjalankan untuk pengembangan

1. Dari root repo, jalankan backend web sesuai panduannya. Untuk server PHP bawaan:

   ```powershell
   php -S 127.0.0.1:8000 -t web backend/public/router.php
   ```

2. Buka terminal lain dan jalankan Electron:

   ```powershell
   Set-Location -LiteralPath 'C:\TicTacToe\rtrw\SISTEM-RT-RW\desktop\electron'
   npm.cmd install
   npm.cmd start
   ```

Secara default aplikasi membuka Web produksi di `https://rtrw-5fjj.netlify.app/`, yang meneruskan permintaan API ke backend Wasmer. Jika PowerShell memblokir `npm.ps1`, gunakan `npm.cmd` seperti contoh di atas; tidak perlu mengubah Execution Policy.

Untuk memakai server PHP lokal pada pengembangan:

```powershell
npm.cmd start -- --url=http://127.0.0.1:8000/
```

Untuk memakai URL web lain:

```powershell
npm.cmd start -- --url=https://alamat-web-anda/
```

URL juga dapat diatur melalui variabel lingkungan `RTRW_WEB_URL`. Argumen `--url` memiliki prioritas lebih tinggi daripada variabel tersebut.

HTTP hanya diizinkan untuk loopback (`localhost`, `127.0.0.0/8`, dan `::1`) saat pengembangan lokal. Untuk server yang dijalankan di komputer atau jaringan lain, gunakan HTTPS dengan sertifikat yang dipercaya sistem operasi. Server PHP bawaan melalui HTTP tidak dapat digunakan langsung sebagai URL desktop jarak jauh.

## Membuat installer Windows

```powershell
Set-Location -LiteralPath 'C:\TicTacToe\rtrw\SISTEM-RT-RW\desktop\electron'
npm.cmd install
npm.cmd run dist
```

Installer dan aplikasi hasil build berada di `dist`. Komputer pengguna tetap harus dapat menjangkau server web/backend yang dipakai. Untuk server produksi, gunakan HTTPS.

## Keamanan

Electron menonaktifkan akses Node.js dari halaman web, mengaktifkan sandbox dan context isolation, serta membatasi navigasi aplikasi ke origin yang dikonfigurasi. Tautan HTTP/HTTPS ke origin lain dibuka di browser sistem.
