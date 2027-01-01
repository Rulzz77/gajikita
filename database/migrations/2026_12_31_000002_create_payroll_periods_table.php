<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payroll_periods', function (Blueprint $table) {
            $table->id(); $table->unsignedTinyInteger('period_month'); $table->unsignedSmallInteger('period_year'); $table->enum('status', ['draft', 'processed'])->default('draft'); $table->timestamp('created_at')->useCurrent(); $table->timestamp('processed_at')->nullable();
            $table->unique(['period_month', 'period_year'], 'uq_payroll_period'); $table->index(['status', 'period_year', 'period_month'], 'idx_payroll_status_period');
        });
    }
    public function down(): void { Schema::dropIfExists('payroll_periods'); }
};
