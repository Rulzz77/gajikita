# Analisis Skalabilitas

## Kondisi dan asumsi

GajiKita adalah prototipe asesmen untuk organisasi kecil-menengah. Beban uji harus ditentukan pada mesin dan dataset asesmen, bukan diklaim dari angka simulasi.

## Strategi

1. Pagination untuk daftar karyawan dan periode.
2. Indeks pada status/nama karyawan, departemen, status/periode payroll, dan foreign key periode absensi.
3. Eager loading absensi per periode menghindari N+1 pada layar absensi dan saat memproses payroll.
4. Agregasi total gaji dilakukan di database.
5. Payroll memakai transaksi dengan row lock di periode agar proses tidak berjalan ganda.
6. Payroll item menyimpan snapshot nama, kode, departemen, jabatan, dan komponen gaji agar histori tidak berubah saat profil karyawan diperbarui.

## Batas saat ini

- Pemrosesan payroll dilakukan sinkron dalam satu transaksi; untuk volume sangat besar pertimbangkan batch/queue dengan desain idempotensi.
- Belum ada multi-tenant, role-based access control bertingkat, approval berlapis, audit log, atau integrasi bank.
- Nilai ukur waktu respons, throughput, dan penggunaan memori harus dicatat saat profiling lokal.

## Rencana pengukuran

Catat versi PHP, Laravel, DBMS, spesifikasi perangkat, jumlah karyawan, waktu query, median, P95, dan output `EXPLAIN` untuk daftar karyawan serta query payroll. Jangan menyatakan target tercapai tanpa hasil aktual.
