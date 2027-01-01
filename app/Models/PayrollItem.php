<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollItem extends Model
{
    public const UPDATED_AT = null;
    protected $fillable = ['payroll_period_id', 'employee_id', 'employee_code', 'employee_name', 'department', 'position', 'basic_salary', 'position_allowance', 'transport_allowance', 'overtime_pay', 'bonus', 'deductions', 'gross_salary', 'net_salary'];
    protected function casts(): array { return ['basic_salary' => 'decimal:2', 'position_allowance' => 'decimal:2', 'transport_allowance' => 'decimal:2', 'overtime_pay' => 'decimal:2', 'bonus' => 'decimal:2', 'deductions' => 'decimal:2', 'gross_salary' => 'decimal:2', 'net_salary' => 'decimal:2']; }
    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }
    public function period(): BelongsTo { return $this->belongsTo(PayrollPeriod::class, 'payroll_period_id'); }
}
