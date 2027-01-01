<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('attendance_summaries', function (Blueprint $table) {
            $table->id(); $table->foreignId('employee_id')->constrained()->cascadeOnUpdate()->restrictOnDelete(); $table->foreignId('payroll_period_id')->constrained('payroll_periods')->cascadeOnUpdate()->cascadeOnDelete(); $table->unsignedTinyInteger('present_days')->default(0); $table->decimal('overtime_hours', 7, 2)->default(0); $table->unsignedTinyInteger('unpaid_leave_days')->default(0); $table->decimal('bonus', 15, 2)->default(0); $table->decimal('other_deductions', 15, 2)->default(0); $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unique(['employee_id', 'payroll_period_id'], 'uq_attendance_employee_period'); $table->index('payroll_period_id', 'idx_attendance_period');
        });
    }
    public function down(): void { Schema::dropIfExists('attendance_summaries'); }
};
