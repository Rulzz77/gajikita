# Skrip Demo BNSP - 15 Menit

1. **Menit 0-2:** jelaskan kebutuhan, aktor admin, alur penggajian dan batasan sistem.
2. **Menit 2-4:** login dan tunjukkan dashboard.
3. **Menit 4-6:** tambah/edit karyawan dan jelaskan validasi serta relasi database.
4. **Menit 6-8:** pilih periode dan simpan ringkasan absensi.
5. **Menit 8-11:** jalankan payroll; tunjukkan kalkulator, service, transaksi, dan status periode.
6. **Menit 11-13:** lihat rincian payroll dan cetak slip.
7. **Menit 13-15:** buka migration, query, test, log/profiling, dan pemetaan unit kompetensi.

## Antisipasi tanya jawab

- Mengapa transaksi? Agar item payroll dan status periode tersimpan seluruhnya atau dibatalkan bersama.
- Bagaimana mencegah payroll ganda? Kunci baris periode, cek status Draft, unique constraint periode-karyawan.
- Mengapa Eloquent? Relasi dan query lebih mudah dipelihara; query SQL tetap dapat diperiksa.
- Apa batasan rumus? Hanya simulasi; belum pajak, BPJS, THR dan kebijakan perusahaan.
