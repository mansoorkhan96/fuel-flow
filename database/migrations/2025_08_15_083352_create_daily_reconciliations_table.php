<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daily_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->date('reconciliation_date');
            $table->decimal('expected_cash', 10, 2);
            $table->decimal('actual_cash', 10, 2);
            $table->decimal('credit_sales_amount', 10, 2)->default(0);
            $table->decimal('loan_payments_received', 10, 2)->default(0);
            $table->decimal('total_expenses', 10, 2)->default(0);
            $table->decimal('variance', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->json('fuel_stock_levels')->nullable();
            $table->timestamps();

            $table->unique('reconciliation_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_reconciliations');
    }
};
