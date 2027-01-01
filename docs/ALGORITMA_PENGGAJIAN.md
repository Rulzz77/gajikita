# Algoritma Penggajian

## Aturan simulasi

- Upah lembur = jam lembur × (gaji pokok / 173) × 1,5.
- Potongan tidak masuk = hari tanpa upah × (gaji pokok / 25).
- Total potongan = potongan tidak masuk + potongan lain.
- Gaji kotor = gaji pokok + tunjangan jabatan + tunjangan transport + upah lembur + bonus.
- Gaji bersih = gaji kotor − total potongan.

Semua nilai uang dibulatkan ke dua angka desimal pada hasil kalkulator.

## Pseudocode

```text
validasi seluruh input sebagai angka >= 0
jika lembur > 300 atau hari tanpa upah > 31: tolak
upah_lembur = jam_lembur * (gaji_pokok / 173) * 1.5
potongan_absen = hari_tanpa_upah * (gaji_pokok / 25)
total_potongan = potongan_absen + potongan_lain
gaji_kotor = gaji_pokok + tunjangan_jabatan + tunjangan_transport + upah_lembur + bonus
gaji_bersih = gaji_kotor - total_potongan
simpan item payroll dan ubah status periode dalam satu transaksi
```

## Contoh

Gaji pokok Rp6.500.000, tunjangan jabatan Rp750.000, transport Rp300.000, lembur 6 jam, bonus Rp0, tanpa hari tanpa upah dan potongan lain.

- Lembur = 6 × (6.500.000 / 173) × 1,5 = Rp338.150,29 (pembulatan dua desimal).
- Gaji kotor = Rp7.888.150,29.
- Gaji bersih = Rp7.888.150,29.

> Catatan: angka contoh di test kode mengikuti hasil kalkulator yang sama. Rumus ini bukan perhitungan resmi pajak, BPJS, THR, atau regulasi pengupahan.
