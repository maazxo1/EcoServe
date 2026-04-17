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
        Schema::create('daily_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->string('transport_mode', 100);
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->decimal('electricity_kwh', 8, 2)->nullable();
            $table->decimal('water_liters', 8, 2)->nullable();
            $table->decimal('waste_kg', 8, 2)->nullable();
            $table->decimal('recycled_kg', 8, 2)->nullable();
            $table->string('meals_type', 100)->nullable();
            $table->integer('meals_count')->nullable();
            $table->decimal('total_co2', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('date');
            $table->index(['user_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_activities');
    }
};
