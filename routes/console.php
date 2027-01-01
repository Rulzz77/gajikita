<?php

use App\Models\Employee;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('gajikita:about', function () {
    $this->info('GajiKita - Sistem Informasi Penggajian untuk demonstrasi BNSP.');
})->purpose('Menampilkan informasi singkat aplikasi GajiKita.');

Artisan::command('gajikita:profile {iterations=25}', function (int $iterations) {
    $iterations = max(5, min(100, $iterations));
    $durations = [];
    DB::listen(function ($query) use (&$durations) {
        if (str_contains(strtolower($query->sql), 'select')) {
            $durations[] = $query->time;
        }
    });

    for ($i = 0; $i < $iterations; $i++) {
        Employee::query()->where('is_active', true)->orderBy('full_name')->limit(100)->get(['id', 'employee_code', 'full_name', 'department']);
    }

    sort($durations);
    $count = count($durations);
    $average = $count ? array_sum($durations) / $count : 0;
    $median = $count ? $durations[(int) floor(($count - 1) / 2)] : 0;
    $p95 = $count ? $durations[(int) min($count - 1, ceil($count * 0.95) - 1)] : 0;

    $this->table(['Metrik', 'Hasil'], [
        ['Pengulangan', $iterations],
        ['Jumlah query SELECT tercatat', $count],
        ['Rata-rata (ms)', number_format($average, 3)],
        ['Median (ms)', number_format($median, 3)],
        ['P95 (ms)', number_format($p95, 3)],
    ]);
    $this->info('EXPLAIN query utama:');
    $explain = DB::select('EXPLAIN SELECT id, employee_code, full_name, department FROM employees WHERE is_active = ? ORDER BY full_name LIMIT 100', [1]);
    $this->line(json_encode($explain, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $this->comment('Catat hasil aktual beserta spesifikasi mesin dan jumlah data. Hasil ini hanya mengukur lingkungan lokal saat perintah dijalankan.');
})->purpose('Mengukur query daftar karyawan dan menampilkan EXPLAIN.');
