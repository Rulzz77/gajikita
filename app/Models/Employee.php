<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = ['employee_code', 'full_name', 'department', 'position', 'basic_salary', 'position_allowance', 'transport_allowance', 'is_active'];
    protected function casts(): array { return ['basic_salary' => 'decimal:2', 'position_allowance' => 'decimal:2', 'transport_allowance' => 'decimal:2', 'is_active' => 'boolean']; }
    public function attendanceSummaries(): HasMany { return $this->hasMany(AttendanceSummary::class); }
    public function payrollItems(): HasMany { return $this->hasMany(PayrollItem::class); }
}
