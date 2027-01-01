# GajiKita - Sistem Informasi Penggajian (Laravel 13)

Aplikasi web untuk proyek asesmen BNSP skema **Analis Program**. Fitur: dashboard, master karyawan, ringkasan absensi, periode payroll, kalkulasi gaji, rincian payroll, dan slip gaji.

## Stack dan persyaratan
- Laravel 13 + PHP 8.3+ dan Composer 2.
- Blade (frontend), Eloquent ORM / Query Builder, MySQL 8 atau MariaDB 10.5+.
- PHPUnit; CSS/JavaScript ringan tanpa Node.js atau build frontend.
- Ekstensi PHP: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`.

## Instalasi dengan Laragon
1. Pastikan PHP aktif minimal 8.3.
2. `git clone https://github.com/Rulzz77/gajikita.git` lalu `cd gajikita`.
3. `composer install`
4. `copy .env.example .env` lalu `php artisan key:generate`
5. Buat database MySQL bernama `gajikita`, sesuaikan `DB_*` di `.env`.
6. `php artisan migrate --seed`
7. `php artisan serve`, lalu buka `http://127.0.0.1:8000`.

Untuk Laragon virtual host, arahkan document root ke folder `public/`, bukan root repo.

### Akun demo
- Email: `admin@payroll.local`
- Password: `Admin123!`

Ganti kredensial demo sebelum penggunaan di luar komputer asesmen.

## Perintah penting
```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan route:list
composer test
php artisan gajikita:profile 25
php artisan serve
```

Test menggunakan SQLite in-memory (pastikan `pdo_sqlite` aktif). Jalankan `composer test` untuk mengeksekusi PHPUnit. GitHub Actions memvalidasi manifest Composer, memasang dependency, lalu menjalankan suite PHPUnit pada setiap pull request ke `main`. Profiling mencatat waktu query aktual di komputer yang menjalankannya; jangan menyalin angka dari lingkungan lain.

## Pemetaan BNSP
Pemetaan 10 unit kompetensi: `docs/MAPPING_UNIT_BNSP.md`. Algoritma: `docs/ALGORITMA_PENGGAJIAN.md`. SQL demonstrasi: `database/queries_demo.sql`. Alur presentasi: `docs/SKRIP_DEMO_15_MENIT.md`.

## Batasan
Rumus dalam `app/Services/PayrollCalculator.php` merupakan **aturan simulasi pembelajaran**, bukan perhitungan payroll resmi. PPh 21, BPJS, THR, dan seluruh aturan pengupahan belum dicakup. Validasi aturan aktual diperlukan sebelum penggunaan operasional.
