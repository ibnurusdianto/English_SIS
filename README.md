# Bimbel English SIS

Sistem informasi bimbel Bahasa Inggris (jenjang SD, SMP, SMA) berbasis Laravel 13, MySQL, Vite, dan AdminLTE 4 (Bootstrap 5.3).

## Modul Aplikasi

- **Umum**: login/logout berbasis role (`admin`, `tutor`, `siswa`, `orangtua`), lupa kata sandi, manajemen pengguna, data master jenjang/kelas/tutor/siswa/orang tua, profil pengguna yang dapat diedit, log aktivitas (`spatie/laravel-activitylog`), notifikasi WhatsApp otomatis melalui antrean (`NotificationChannel` dengan driver `log` default atau `http`), import data siswa/anggota Excel dengan validasi per baris, serta backup database dan berkas harian.
- **Rekap**: jadwal belajar dan kalender mingguan dengan deteksi bentrok, sesi pertemuan, absensi siswa massal dan scan QR/RFID, absensi tutor manual dan selfie GPS berbasis radius lokasi, input nilai per komponen dan statistik, tagihan SPP/pendaftaran dengan pembayaran sebagian/lunas serta kuitansi PDF, rekap tunggakan PDF, rapor perkembangan periodik PDF, dan portal orang tua.
- **Pembelajaran**: course, modul, materi terurut (teks rich editor, tautan, lampiran PDF, audio listening HTML5 privat, video YouTube unlisted), bank soal, kuis otomatis berbatas waktu dan percobaan, tugas dengan rekaman suara HTML5 `MediaRecorder` serta kontrak stub aman `AiSpeakingAssessor`, skor per 4 skill + grafik radar, forum diskusi, kelas virtual live, analitik pola belajar, pengumuman, gamifikasi dan leaderboard (dinonaktifkan otomatis untuk siswa SD), latihan vocabulary Spaced Repetition (SRS).
- **Perpustakaan**: data buku dan kategori, anggota perpustakaan, sirkulasi peminjaman/pengembalian/perpanjangan dengan penguncian transaksi (`lockForUpdate`), denda keterlambatan otomatis, label QR buku batch PDF, kartu anggota PDF, katalog publik tanpa login, rekomendasi buku, ulasan dan rating dengan moderasi, pengingat jatuh tempo harian otomatis, pengadaan koleksi, buku tamu, dan penyusutan koleksi (weeding).

## Prasyarat Sistem

- PHP 8.3+ (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`)
- Composer 2+
- MySQL 8+ / MariaDB 10.6+
- Node.js 20+ dan npm

## Panduan Instalasi dari Nol (Lokal)

1. Pasang dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```
2. Salin berkas lingkungan dan buat kunci enkripsi aplikasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Sesuaikan koneksi database pada `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bimbel_sis
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat database kosong `bimbel_sis` di MySQL, lalu jalankan migrasi, seeder data contoh, dan tautan penyimpanan:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
5. Bangun aset frontend dengan Vite:
   ```bash
   npm run build
   ```
6. Jalankan server pengembangan dan worker antrean:
   ```bash
   php artisan serve
   php artisan queue:work
   ```

## Akun Login Demo (Hasil Seeder)

Seluruh akun demo menggunakan kata sandi `password`:

- Admin: `admin@bimbel-english.test`
- Tutor 1: `tutor1@bimbel-english.test`
- Tutor 2: `tutor2@bimbel-english.test`
- Siswa 1: `siswa1@bimbel-english.test`
- Orang Tua 1: `orangtua1@bimbel-english.test`

## Panduan Deploy Produksi (Ringkas)

### 1. Konfigurasi Lingkungan & HTTPS

Atur variabel berikut di `.env` produksi dan arahkan DocumentRoot web server (Nginx/Apache) ke folder `public/`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.example
APP_TIMEZONE=Asia/Jakarta
QUEUE_CONNECTION=database
WHATSAPP_DRIVER=http
WHATSAPP_HTTP_ENDPOINT=https://gateway.example/send
WHATSAPP_HTTP_TOKEN=token-rahasia
```

`AppServiceProvider` memaksa skema `URL::forceScheme('https')` otomatis saat `APP_ENV=production`. Pastikan sertifikat SSL/TLS terpasang pada Nginx atau Apache reverse proxy dengan header `X-Forwarded-Proto https`.

### 2. Izin Direktori Storage & Cache

Pastikan proses web server (misal `www-data`) memiliki izin tulis ke folder `storage/` dan `bootstrap/cache/`. Berkas privat siswa, selfie tutor, audio listening, dan lampiran disimpan di `storage/app/private` (`disk('local')`) dan hanya diakses lewat route berotorisasi:

```bash
chmod -R 775 storage bootstrap/cache
php artisan storage:link
```

### 3. Optimasi Cache & Build Produksi

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4. Queue Worker (`Supervisor`)

Jalankan `queue:work` terus-menerus agar pengiriman notifikasi WhatsApp dan pengingat jatuh tempo berjalan di latar belakang:

```ini
[program:bimbel-sis-worker]
command=php /var/www/bimbel_english_sis/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/bimbel_english_sis/storage/logs/worker.log
```

### 5. Cron Scheduler Harian

Tambahkan satu baris cron pada user server agar backup otomatis harian (pukul `01:00` / `01:30` WIB, retensi `14` hari) dan pengiriman pengingat jatuh tempo perpustakaan berjalan otomatis:

```cron
* * * * * cd /var/www/bimbel_english_sis && php artisan schedule:run >> /dev/null 2>&1
```

## Pengaturan Feature Flag (`config/features.php`)

Seluruh fitur opsional dikontrol melalui `.env` (`FEATURE_*`, default `true` di `config/features.php`). Tabel database tetap dimigrasi meskipun suatu flag bernilai `false`; flag hanya memblokir akses route dengan HTTP `404`, menyembunyikan menu sidebar, dan menyembunyikan tombol UI terkait.

Setiap kali mengubah nilai `FEATURE_*` pada `.env`, jalankan:

```bash
php artisan config:clear
```

## Sinkronisasi ke GitHub (Dari Mesin Lokal dengan Git)

Apabila Git sudah terpasang di lingkungan lokal Anda:

```bash
git init
git checkout -b master
git add .
git commit -m "Implementasi sistem informasi bimbel Bahasa Inggris fase 1-5"
git remote add origin https://github.com/ibnurusdianto/English_SIS.git
git push -u origin master
```
