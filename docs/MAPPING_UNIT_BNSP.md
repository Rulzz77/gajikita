# Pemetaan Unit Kompetensi BNSP - GajiKita

| Kode Unit | Unit Kompetensi | Implementasi / Bukti di Proyek |
|---|---|---|
| J.620100.002.01 | Menganalisis skalabilitas perangkat lunak | Indeks database, pagination, eager loading, transaksi payroll; lihat `ANALISIS_SKALABILITAS.md`. |
| J.620100.020.02 | Menggunakan SQL | Query Eloquent, migration, relasi, agregasi dan query demonstrasi. |
| J.620100.021.02 | Menerapkan akses basis data | Model Eloquent, konfigurasi koneksi Laravel, validasi, transaksi, dan prepared statements melalui Query Builder. |
| J.620100.022.02 | Mengimplementasikan algoritma pemrograman | `app/Services/PayrollCalculator.php` dan `PayrollService.php`. |
| J.620100.023.02 | Membuat dokumen kode program | README, dokumentasi algoritma, ERD, coding guidelines, dan pemetaan ini. |
| J.620100.025.02 | Melakukan debugging | Laravel log, `APP_DEBUG` lokal, validasi dan exception handling. |
| J.620100.031.01 | Melakukan profiling program | Laravel query log / `DB::listen`, `EXPLAIN` pada query daftar dan payroll; lihat `DEBUGGING_PROFILING_CODE_REVIEW.md`. |
| J.620100.032.01 | Menerapkan code review | Review controller, service, validasi, transaksi, dan query; lihat coding guidelines. |
| J.620100.033.02 | Melaksanakan pengujian unit program | `tests/Unit/PayrollCalculatorTest.php`. |
| J.620100.034.02 | Melaksanakan pengujian integrasi program | `tests/Feature/AuthenticationTest.php` dan skenario payroll yang dijalankan pada DB testing. |

## Alur demonstrasi

1. Login admin.
2. Tambah karyawan.
3. Periksa periode dan input ringkasan absensi.
4. Jalankan payroll.
5. Periksa rincian payroll dan buka slip gaji.
6. Tunjukkan migration, model, SQL, service algoritma, log, dan hasil test.

> Rumus payroll adalah aturan simulasi proyek pendidikan. Validasi kebijakan perusahaan, pajak, BPJS, dan peraturan ketenagakerjaan berada di luar cakupan prototipe.
