<?php

namespace App\Services;

use InvalidArgumentException;

/** Aturan simulasi pendidikan, bukan formula pajak atau ketentuan payroll resmi. */
class PayrollCalculator
{
    public const HOURLY_DIVISOR = 173.0;
    public const DAILY_DIVISOR = 25.0;
    public const OVERTIME_MULTIPLIER = 1.5;

    public function calculate(array $input): array
    {
        $basic = $this->nonNegative($input['basic_salary'] ?? 0, 'Gaji pokok');
        $position = $this->nonNegative($input['position_allowance'] ?? 0, 'Tunjangan jabatan');
        $transport = $this->nonNegative($input['transport_allowance'] ?? 0, 'Tunjangan transport');
        $hours = $this->nonNegative($input['overtime_hours'] ?? 0, 'Jam lembur');
        $bonus = $this->nonNegative($input['bonus'] ?? 0, 'Bonus');
        $unpaidDays = $this->nonNegative($input['unpaid_leave_days'] ?? 0, 'Hari tanpa upah');
        $otherDeductions = $this->nonNegative($input['other_deductions'] ?? 0, 'Potongan lain');

        if ($unpaidDays > 31 || $hours > 300) {
            throw new InvalidArgumentException('Jumlah hari tanpa upah atau jam lembur di luar batas wajar.');
        }

        $overtimePay = $hours * ($basic / self::HOURLY_DIVISOR) * self::OVERTIME_MULTIPLIER;
        $unpaidDeduction = $unpaidDays * ($basic / self::DAILY_DIVISOR);
        $deductions = $unpaidDeduction + $otherDeductions;
        $gross = $basic + $position + $transport + $overtimePay + $bonus;

        return [
            'basic_salary' => round($basic, 2),
            'position_allowance' => round($position, 2),
            'transport_allowance' => round($transport, 2),
            'overtime_pay' => round($overtimePay, 2),
            'bonus' => round($bonus, 2),
            'unpaid_deduction' => round($unpaidDeduction, 2),
            'other_deductions' => round($otherDeductions, 2),
            'deductions' => round($deductions, 2),
            'gross_salary' => round($gross, 2),
            'net_salary' => round($gross - $deductions, 2),
        ];
    }

    private function nonNegative(mixed $value, string $label): float
    {
        if (!is_numeric($value) || (float) $value < 0 || !is_finite((float) $value)) {
            throw new InvalidArgumentException($label.' harus berupa angka nol atau lebih.');
        }
        return (float) $value;
    }
}
