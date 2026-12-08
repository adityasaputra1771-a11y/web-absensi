# Absensi Digital SMPN 3 Kragilan

Aplikasi Laravel untuk absensi masuk kelas 7, 8, dan 9 melalui QR Code, dengan halaman scanner publik dan panel admin terpisah.

## Menjalankan aplikasi

Persyaratan: PHP 8.2+, Composer, MySQL, serta ekstensi PHP `pdo_mysql`, `zip`, `dom`, dan `xmlreader`.

1. Buat database MySQL bernama `absensi_smpn3`.
2. Atur `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.
3. Isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dengan kredensial admin yang kuat.
4. Jalankan:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```

Halaman absensi tersedia di `/`. Tanggal dan jam pada scanner mengikuti waktu server Asia/Jakarta. Absensi otomatis ditutup setiap hari Minggu, dan endpoint server juga menolak scan pada hari libur mingguan tersebut. Panel pengelolaan tersedia di `/admin/login`. Seeder menyiapkan kelas 7F beserta 36 siswa dari data sekolah, kelas 8A–8E dan 9A–9E, batas masuk pukul 07.00, dan satu akun admin sesuai nilai `.env`.

## Scanner

Browser perlu izin kamera dan akses aman HTTPS (localhost diperbolehkan). Petugas mengaktifkan kamera, lalu siswa menunjukkan QR yang dibuat dari panel admin. Token QR bersifat acak; jangan membagikan token mentah selain kepada siswa pemiliknya. Scan divalidasi server, dan indeks unik database memastikan satu catatan per siswa per tanggal.

## Panel admin

Admin dapat menambah siswa (opsional foto), mengunduh QR siswa, mencari siswa berdasarkan NIS/nama/kelas, mengubah data siswa, mengelola nama kelas, mengubah batas waktu masuk, memeriksa absensi hari ini, mengoreksi status dengan catatan di log aplikasi, serta mengunduh laporan `.xlsx` harian berformat.

## Hosting dan login dari beberapa laptop

Atur document root hosting ke folder `public` dan arahkan semua pengguna ke satu alamat HTTPS. Gunakan database MySQL yang sama untuk aplikasi serta sesi. Pada `.env` hosting, gunakan pengaturan berikut dan pertahankan `APP_KEY` yang sama setiap kali aplikasi diperbarui.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://absensi.example.org
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_DOMAIN=null
```

Setelah mengunggah versi baru, jalankan `php artisan migrate --force` lalu `php artisan optimize:clear`. Jika aplikasi berjalan di beberapa server, gunakan database, `APP_KEY`, dan konfigurasi sesi yang sama di semua server.

Buat satu akun per guru melalui menu **Guru Piket**. Guru membuka **Login Admin / Guru Piket** dari laptop masing-masing untuk mengakses dashboard yang sama dengan admin. Menu **Guru Piket** menampilkan login dan aktivitas per sesi dalam WIB. Setiap browser memiliki sesi sendiri dan keluar dari satu browser tidak mengakhiri sesi browser lain.

Untuk deployment ke Vercel, lihat [panduan deployment Vercel](DEPLOY-VERCEL.md).

## Pengujian

```powershell
php artisan test
```

Pemeriksaan mencakup halaman scanner, token tidak dikenal, kehadiran berhasil, pencegahan scan ganda, pembatasan kelas, dan status terlambat.
