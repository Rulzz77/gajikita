# Debugging, Profiling, dan Code Review

## Debugging

- Reproduksi langkah input dengan akun demo dan dataset seed.
- Gunakan `APP_DEBUG=true` hanya di lokal; kembalikan `false` di lingkungan bersama.
- Periksa `storage/logs/laravel.log` dan validasi request.
- Jangan tampilkan kredensial, password, atau data personal pada log.

## Profiling

- Jalankan `php artisan gajikita:profile 25` untuk mengukur query daftar karyawan (5-100 iterasi).
- Jalankan query demonstrasi di `database/queries_demo.sql` dan `EXPLAIN` untuk memeriksa indeks.
- Uji proses payroll pada dataset yang jumlahnya dicatat.
- Aktifkan `DB::listen` secara sementara di lokal untuk mencatat SQL, binding sensitif harus disamarkan, dan waktu eksekusi.
- Gunakan `EXPLAIN` MySQL untuk memeriksa penggunaan indeks.
- Catat median/P95 dari beberapa pengulangan, bukan hanya satu pengukuran.

## Checklist code review

- Controller tetap tipis; aturan hitung berada di service.
- Request divalidasi sebelum disimpan.
- Semua form POST/PUT/PATCH menggunakan CSRF.
- Query menggunakan Eloquent/Query Builder dan tidak menggabungkan input menjadi SQL mentah.
- Payroll dibungkus transaksi dan periode dikunci.
- Ada foreign key dan unique constraint untuk mencegah duplikasi.
- Uji batas negatif, nilai ekstrem, periode draft, dan payroll yang sudah diproses.
