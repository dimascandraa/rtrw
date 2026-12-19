# Paket Operasional Sistem RT/RW

Dokumen ini melengkapi dokumentasi teknis dengan panduan penggunaan dan
operasional untuk Web, Desktop Electron, Mobile Android (Capacitor), Backend,
dan database.

## Dokumen

- [Panduan Admin](./panduan-admin.md): persiapan, operasi rutin, akses, backup,
  dan penanganan gangguan.
- [Pelatihan dan Serah Terima](./pelatihan-serah-terima.md): agenda pelatihan,
  praktik, daftar hadir, dan checklist penerimaan.
- [Monitoring, Evaluasi, dan Backlog](./monitoring-evaluasi-backlog.md):
  rencana pemantauan awal, indikator, formulir pencatatan, dan usulan prioritas
  versi berikutnya.

## Batas kondisi saat ini

Web dan Desktop Electron memakai UI Web dan Backend REST API yang sama. Mobile
Android membungkus UI Web melalui Capacitor; login Mobile memakai bearer token
API. Ketiga aplikasi tidak mengakses database secara langsung.

Token Mobile saat ini hanya hidup di memori aplikasi. Pengguna harus login
kembali setelah aplikasi dimulai ulang. URL Backend Mobile disimpan di
perangkat. Backend Mobile harus memakai HTTPS dan mengizinkan origin WebView
Android secara eksplisit di `APP_CORS_ALLOWED_ORIGINS`.

Panduan ini adalah paket kesiapan dan monitoring awal, bukan bukti sistem sudah
dipasang atau dipantau di lingkungan produksi. Belum ada data produksi,
hasil observasi, nilai KPI aktual, atau evaluasi pengguna yang dicatat dari
repositori ini. Admin operasional perlu mengisi checklist dan log setelah
lingkungan layanan tersedia.

## Referensi teknis

- [Panduan repository dan menjalankan aplikasi](../../../README.md)
- [Panduan Mobile](../../mobile/README.md)
- [Panduan Backend](../../backend/README.md)
- [Kontrak REST API](../API/README.md)
- [Panduan Desktop](../../desktop/README.md)
