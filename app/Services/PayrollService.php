<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\PayrollItem;
use App\Models\PayrollPeriod;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PayrollService
{
    public function __construct(private readonly PayrollCalculator $calculator) {}

    /** Proses seluruh karyawan aktif secara atomik dan mencegah payroll ganda. */
    public function generate(PayrollPeriod $period): int
    {
        return DB::transaction(function () use ($period): int {
            $lockedPeriod = PayrollPeriod::query()->lockForUpdate()->findOrFail($period->id);
            if ($lockedPeriod->status !== 'draft') {
                throw new RuntimeException('Payroll hanya dapat dibuat untuk periode berstatus Draft.');
            }

            $employees = Employee::query()
                ->where('is_active', true)
                ->with(['attendanceSummaries' => fn ($query) => $query->where('payroll_period_id', $lockedPeriod->id)])
                ->orderBy('full_name')
                ->get();

            if ($employees->isEmpty()) {
                throw new RuntimeException('Belum ada karyawan aktif untuk diproses.');
            }

            foreach ($employees as $employee) {
                $attendance = $employee->attendanceSummaries->first();
                $values = $this->calculator->calculate([
                    'basic_salary' => $employee->basic_salary,
                    'position_allowance' => $employee->position_allowance,
                    'transport_allowance' => $employee->transport_allowance,
                    'overtime_hours' => $attendance?->overtime_hours ?? 0,
                    'bonus' => $attendance?->bonus ?? 0,
                    'unpaid_leave_days' => $attendance?->unpaid_leave_days ?? 0,
                    'other_deductions' => $attendance?->other_deductions ?? 0,
                ]);

                PayrollItem::query()->create([
                    'payroll_period_id' => $lockedPeriod->id,
                    'employee_id' => $employee->id,
                    'employee_code' => $employee->employee_code,
                    'employee_name' => $employee->full_name,
                    'department' => $employee->department,
                    'position' => $employee->position,
                    'basic_salary' => $values['basic_salary'],
                    'position_allowance' => $values['position_allowance'],
                    'transport_allowance' => $values['transport_allowance'],
                    'overtime_pay' => $values['overtime_pay'],
                    'bonus' => $values['bonus'],
                    'deductions' => $values['deductions'],
                    'gross_salary' => $values['gross_salary'],
                    'net_salary' => $values['net_salary'],
                ]);
            }

            $lockedPeriod->update(['status' => 'processed', 'processed_at' => now()]);
            return $employees->count();
        }, 3);
    }
}
