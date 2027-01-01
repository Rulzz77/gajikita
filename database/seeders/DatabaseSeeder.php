<?php

namespace Database\Seeders;

use App\Models\AttendanceSummary;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(['email' => 'admin@payroll.local'], ['name' => 'Administrator', 'password' => Hash::make('Admin123!')]);

        $employees = [
            ['EMP-001', 'Andi Pratama', 'IT', 'Programmer', 6500000, 750000, 300000],
            ['EMP-002', 'Siti Rahmawati', 'Finance', 'Staff Finance', 5700000, 500000, 300000],
            ['EMP-003', 'Budi Santoso', 'Operations', 'Supervisor', 7800000, 1000000, 400000],
            ['EMP-004', 'Dewi Lestari', 'HR', 'HR Officer', 6000000, 600000, 300000],
            ['EMP-005', 'Rizky Maulana', 'IT', 'System Analyst', 8200000, 1100000, 400000],
            ['EMP-006', 'Nadia Putri', 'Marketing', 'Marketing Staff', 5500000, 500000, 300000],
            ['EMP-007', 'Fajar Hidayat', 'Operations', 'Admin Gudang', 5100000, 350000, 300000],
            ['EMP-008', 'Maya Anggraini', 'Finance', 'Accounting Staff', 6200000, 650000, 300000],
        ];

        foreach ($employees as [$code, $name, $department, $position, $basic, $positionAllowance, $transport]) {
            Employee::query()->updateOrCreate(['employee_code' => $code], ['full_name' => $name, 'department' => $department, 'position' => $position, 'basic_salary' => $basic, 'position_allowance' => $positionAllowance, 'transport_allowance' => $transport, 'is_active' => true]);
        }

        $period = PayrollPeriod::query()->firstOrCreate(['period_month' => 12, 'period_year' => 2026], ['status' => 'draft', 'created_at' => now()]);
        foreach (Employee::query()->where('is_active', true)->get() as $employee) {
            AttendanceSummary::query()->updateOrCreate(['employee_id' => $employee->id, 'payroll_period_id' => $period->id], [
                'present_days' => $employee->employee_code === 'EMP-003' ? 24 : ($employee->employee_code === 'EMP-006' ? 23 : 25),
                'overtime_hours' => match ($employee->employee_code) { 'EMP-001' => 6, 'EMP-005' => 4, 'EMP-003' => 3, default => 0 },
                'unpaid_leave_days' => $employee->employee_code === 'EMP-006' ? 1 : 0,
                'bonus' => match ($employee->employee_code) { 'EMP-005' => 250000, 'EMP-003' => 150000, default => 0 },
                'other_deductions' => $employee->employee_code === 'EMP-002' ? 50000 : 0,
                'updated_at' => now(),
            ]);
        }
    }
}
