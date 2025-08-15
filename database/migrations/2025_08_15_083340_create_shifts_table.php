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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('shift_date');
            $table->decimal('petrol_opening_reading', 10, 2)->default(0);
            $table->decimal('petrol_closing_reading', 10, 2)->nullable();
            $table->decimal('petrol_rate_per_liter', 10, 2)->default(0);
            $table->decimal('diesel_opening_reading', 10, 2)->default(0);
            $table->decimal('diesel_closing_reading', 10, 2)->nullable();
            $table->decimal('diesel_rate_per_liter', 10, 2)->default(0);
            $table->decimal('cash_collected', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'shift_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
