<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id(); $table->foreignId('payroll_period_id')->constrained('payroll_periods')->cascadeOnUpdate()->cascadeOnDelete(); $table->foreignId('employee_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('employee_code', 30); $table->string('employee_name', 150); $table->string('department', 100); $table->string('position', 100); $table->decimal('basic_salary', 15, 2); $table->decimal('position_allowance', 15, 2)->default(0); $table->decimal('transport_allowance', 15, 2)->default(0); $table->decimal('overtime_pay', 15, 2)->default(0); $table->decimal('bonus', 15, 2)->default(0); $table->decimal('deductions', 15, 2)->default(0); $table->decimal('gross_salary', 15, 2); $table->decimal('net_salary', 15, 2); $table->timestamp('created_at')->useCurrent();
            $table->unique(['payroll_period_id', 'employee_id'], 'uq_payroll_item_employee_period'); $table->index(['payroll_period_id', 'employee_name'], 'idx_payroll_items_period_employee');
        });
    }
    public function down(): void { Schema::dropIfExists('payroll_items'); }
};
