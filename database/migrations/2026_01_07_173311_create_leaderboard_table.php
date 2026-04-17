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
        Schema::create('leaderboard', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->integer('rank')->default(0);
            $table->decimal('total_co2_saved', 12, 2)->default(0);
            $table->integer('total_points')->default(0);
            $table->integer('streak_days')->default(0);
            $table->integer('achievements_count')->default(0);
            $table->timestamp('last_updated')->nullable();
            $table->timestamps();

            $table->index('rank');
            $table->index('total_points');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaderboard');
    }
};
