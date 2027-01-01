# Rencana Pengujian

| ID | Jenis | Skenario | Hasil yang diharapkan |
|---|---|---|---|
| UT-01 | Unit | Payroll normal dengan lembur | Komponen dan total sesuai rumus. |
| UT-02 | Unit | Hari tanpa upah | Potongan dihitung sesuai divisor simulasi. |
| UT-03 | Unit | Input negatif | Kalkulator menolak input. |
| UT-04 | Unit | Lembur melebihi 300 jam | Kalkulator menolak nilai di luar batas. |
| FT-01 | Feature | Login valid | User terautentikasi dan menuju dashboard. |
| FT-02 | Feature | Guest membuka dashboard | Dialihkan ke halaman login. |
| FT-03 | Integrasi | Tambah karyawan, isi absensi, proses payroll, buka slip | Data tersimpan konsisten dan payroll tidak bisa diproses dua kali. |

Jalankan `composer test`. Catat status aktual dari komputer asesmen dan jangan menyatakan pengujian database lulus sebelum benar-benar dijalankan.
