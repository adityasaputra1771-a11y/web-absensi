# Deploy Laravel ke Vercel

## Prasyarat

- Akun dan proyek Vercel dengan **Framework Preset Container**.
- Database MySQL eksternal yang dapat diakses dari Vercel. Gunakan koneksi TLS sesuai pengaturan penyedia database. Gunakan database kosong terpisah untuk Preview, lalu database produksi untuk data sekolah.
- Akun admin baru untuk instalasi kosong. Jangan gunakan kata sandi lokal sebagai kata sandi produksi.

Vercel membangun `Dockerfile.vercel` dengan FrankenPHP 8.4, Composer, dan Node.js 22. Caddy menyajikan aplikasi hanya dari folder `public`. Aplikasi menyimpan sesi, cache, QR, absensi, riwayat, dan foto baru di MySQL. File laporan dan template sementara memakai direktori sementara Vercel.

## Variabel lingkungan

Tambahkan di **Project Settings → Environment Variables**, dengan nilai terpisah untuk Preview dan Production. Simpan kredensial langsung di Vercel. Container runtime masih beta. Periksa paket akun sebelum memakai proyek untuk operasional sekolah.

| Nama | Nilai |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Jalankan `php artisan key:generate --show` sekali per lingkungan. Simpan hasilnya dan pertahankan saat redeploy. |
| `APP_URL` | Alamat HTTPS stabil Vercel atau domain sendiri. Isi setelah nama proyek diketahui. |
| `APP_LOCALE`, `APP_FALLBACK_LOCALE` | `id` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Dari penyedia MySQL. `DB_PORT` biasanya `3306`. |
| `SESSION_DRIVER`, `CACHE_STORE` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `LOG_CHANNEL` | `stderr` |
| `STUDENT_PHOTOS_IN_DATABASE` | `true` |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Kredensial admin awal. Login pertama membuat akun admin pada database kosong. |

Biarkan `SESSION_DOMAIN` kosong agar login mengikuti domain yang dibuka.

### TiDB Cloud Starter

Untuk database baru, pilih **MySQL-compatible Starter** dengan batas belanja **0** di TiDB Cloud. Buat database untuk aplikasi, lalu sambungkan instance ke proyek `webabsensi` melalui integrasi **TiDB Cloud** di Vercel Marketplace. Pilih variabel **General**. Laravel membaca `TIDB_HOST`, `TIDB_PORT`, `TIDB_DATABASE`, `TIDB_USER`, dan `TIDB_PASSWORD` dari integrasi. Jika sebelumnya ada variabel `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, atau `DB_PASSWORD` untuk server lama di Vercel, hapus atau perbarui nilainya karena variabel itu diprioritaskan.

Container menggunakan CA sistem untuk memverifikasi koneksi TLS. Untuk migrasi dari Windows, salin detail **Connect** dari TiDB ke `.env.vercel-deploy.local` dan isi `MYSQL_ATTR_SSL_CA` dengan lokasi CA bundle di mesin tersebut. Jalankan `php artisan migrate --env=vercel-deploy.local --force` setelah memastikan konfigurasi itu mengarah ke database tujuan.

## Migrasi dan deployment

1. Masuk melalui `npx vercel login`, lalu tautkan folder proyek dengan `npx vercel link`. Jika proyek dibuat dari Git, gunakan repositori privat dan periksa bahwa berkas lokal yang berisi data sekolah tidak ikut terunggah. Untuk folder tanpa repositori Git, Vercel CLI dapat mengunggah langsung.
2. Jalankan `php artisan migrate --force` dari terminal yang mengarah ke **MySQL eksternal yang benar**. Tetapkan variabel koneksi hanya pada proses terminal atau file lingkungan terpisah. Jangan jalankan `migrate:fresh` pada database berisi data. Siapkan struktur database Preview dan Production masing-masing.
3. Dari PowerShell, jalankan `$staging = node scripts/stage-vercel.mjs`. Gunakan folder ini sebagai sumber upload. Isinya dibatasi pada kode dan aset aplikasi.
4. Jalankan `npx vercel deploy --cwd "$staging"` untuk Preview jika proyek sudah memiliki deployment pertama. Untuk deployment Production, jalankan `npx vercel deploy --cwd "$staging" --prod`. Buka `/up` dan halaman utama, lalu uji login, scan QR, dan laporan. Gunakan alamat HTTPS produksi yang sama di semua laptop.

## Jika ingin membawa data lama

Migrasi Laravel hanya membuat atau memperbarui tabel. Data siswa, QR, absensi, akun, dan aktivitas di SQLite lokal perlu dipindahkan secara terpisah ke MySQL melalui cadangan yang aman, dengan ID dan token QR dipertahankan. Jangan unggah SQLite atau dump SQL ke Vercel sebagai bagian dari sumber aplikasi. Foto lama dalam folder lokal juga perlu disalin ke penyimpanan tujuan. Pengaturan database untuk foto berlaku untuk unggahan baru.
