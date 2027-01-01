<?php

namespace Tests\Unit;

use App\Services\PayrollCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PayrollCalculatorTest extends TestCase
{
    #[Test]
    public function it_calculates_regular_payroll(): void
    {
        $result = (new PayrollCalculator())->calculate(['basic_salary' => 6500000, 'position_allowance' => 750000, 'transport_allowance' => 300000, 'overtime_hours' => 6, 'bonus' => 0, 'unpaid_leave_days' => 0, 'other_deductions' => 0]);
        $this->assertSame(338150.29, $result['overtime_pay']);
        $this->assertSame(7888150.29, $result['gross_salary']);
        $this->assertSame(7888150.29, $result['net_salary']);
    }

    #[Test]
    public function it_calculates_unpaid_leave_deduction(): void
    {
        $result = (new PayrollCalculator())->calculate(['basic_salary' => 5000000, 'unpaid_leave_days' => 2]);
        $this->assertSame(400000.0, $result['deductions']);
        $this->assertSame(4600000.0, $result['net_salary']);
    }

    #[Test]
    public function it_rejects_negative_values(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new PayrollCalculator())->calculate(['basic_salary' => -1]);
    }

    #[Test]
    public function it_rejects_unreasonable_overtime(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new PayrollCalculator())->calculate(['basic_salary' => 5000000, 'overtime_hours' => 301]);
    }
}
