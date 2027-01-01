<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceSummary extends Model
{
    public $timestamps = false;
    protected $fillable = ['employee_id', 'payroll_period_id', 'present_days', 'overtime_hours', 'unpaid_leave_days', 'bonus', 'other_deductions', 'updated_at'];
    protected function casts(): array { return ['present_days' => 'integer', 'overtime_hours' => 'decimal:2', 'unpaid_leave_days' => 'integer', 'bonus' => 'decimal:2', 'other_deductions' => 'decimal:2', 'updated_at' => 'datetime']; }
    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }
    public function period(): BelongsTo { return $this->belongsTo(PayrollPeriod::class, 'payroll_period_id'); }
}
