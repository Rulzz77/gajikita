<?php

namespace Tests\Feature;

use App\Models\AttendanceSummary;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PayrollWorkflowTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function admin_can_process_payroll_and_open_employee_payslip(): void
    {
        $admin = User::query()->create(['name' => 'Admin Test', 'email' => 'admin@test.local', 'password' => 'password123']);
        $employee = Employee::query()->create([
            'employee_code' => 'EMP-TEST', 'full_name' => 'Andi Test', 'department' => 'IT', 'position' => 'Programmer',
            'basic_salary' => 6500000, 'position_allowance' => 750000, 'transport_allowance' => 300000, 'is_active' => true,
        ]);
        $period = PayrollPeriod::query()->create(['period_month' => 1, 'period_year' => 2027, 'status' => 'draft', 'created_at' => now()]);
        AttendanceSummary::query()->create([
            'employee_id' => $employee->id, 'payroll_period_id' => $period->id, 'present_days' => 25,
            'overtime_hours' => 6, 'unpaid_leave_days' => 0, 'bonus' => 0, 'other_deductions' => 0, 'updated_at' => now(),
        ]);

        $response = $this->actingAs($admin)->post(route('payroll.generate', $period));
        $response->assertRedirect(route('payroll.show', $period));
        $this->assertDatabaseHas('payroll_periods', ['id' => $period->id, 'status' => 'processed']);
        $this->assertDatabaseHas('payroll_items', ['payroll_period_id' => $period->id, 'employee_id' => $employee->id, 'net_salary' => '7888150.29']);

        $item = $period->payrollItems()->firstOrFail();
        $this->get(route('payroll.payslip', [$period, $item]))->assertOk()->assertSee('Andi Test')->assertSee('SLIP GAJI');
    }
}
