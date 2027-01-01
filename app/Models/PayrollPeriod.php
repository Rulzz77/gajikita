<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class PayrollPeriod extends Model
{
    public $timestamps = false;
    protected $fillable = ['period_month', 'period_year', 'status', 'processed_at'];
    protected function casts(): array { return ['period_month' => 'integer', 'period_year' => 'integer', 'processed_at' => 'datetime', 'created_at' => 'datetime']; }
    public function attendanceSummaries(): HasMany { return $this->hasMany(AttendanceSummary::class); }
    public function payrollItems(): HasMany { return $this->hasMany(PayrollItem::class); }
    public function getLabelAttribute(): string { return Carbon::create($this->period_year, $this->period_month, 1)->locale('id')->translatedFormat('F Y'); }
}
