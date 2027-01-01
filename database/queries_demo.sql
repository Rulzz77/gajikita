-- Query demonstrasi SQL untuk asesmen BNSP.
-- Jalankan pada database gajikita setelah migration dan seeder.

-- 1. Daftar karyawan aktif, urut berdasarkan nama.
SELECT employee_code, full_name, department, position, basic_salary
FROM employees
WHERE is_active = 1
ORDER BY full_name ASC;

-- 2. Ringkasan absensi per periode.
SELECT e.employee_code, e.full_name, a.present_days, a.overtime_hours,
       a.unpaid_leave_days, a.bonus, a.other_deductions
FROM employees e
LEFT JOIN attendance_summaries a ON a.employee_id = e.id
LEFT JOIN payroll_periods p ON p.id = a.payroll_period_id
WHERE p.period_month = 12 AND p.period_year = 2026
ORDER BY e.full_name;

-- 3. Rekap gaji bersih per periode yang telah diproses.
SELECT p.period_year, p.period_month, COUNT(pi.id) AS jumlah_karyawan,
       SUM(pi.gross_salary) AS total_gaji_kotor,
       SUM(pi.deductions) AS total_potongan,
       SUM(pi.net_salary) AS total_gaji_bersih
FROM payroll_periods p
JOIN payroll_items pi ON pi.payroll_period_id = p.id
WHERE p.status = 'processed'
GROUP BY p.id, p.period_year, p.period_month
ORDER BY p.period_year DESC, p.period_month DESC;

-- 4. Profiling query: gunakan EXPLAIN untuk memeriksa pemilihan indeks.
EXPLAIN SELECT id, employee_code, full_name, department
FROM employees
WHERE is_active = 1
ORDER BY full_name;
