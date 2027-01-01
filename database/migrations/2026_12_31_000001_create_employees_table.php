<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id(); $table->string('employee_code', 30)->unique(); $table->string('full_name', 150); $table->string('department', 100); $table->string('position', 100); $table->decimal('basic_salary', 15, 2)->default(0); $table->decimal('position_allowance', 15, 2)->default(0); $table->decimal('transport_allowance', 15, 2)->default(0); $table->boolean('is_active')->default(true); $table->timestamps();
            $table->index(['is_active', 'full_name'], 'idx_employees_active_name'); $table->index('department', 'idx_employees_department');
        });
    }
    public function down(): void { Schema::dropIfExists('employees'); }
};
