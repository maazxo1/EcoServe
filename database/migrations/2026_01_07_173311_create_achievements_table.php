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
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('badge_icon', 50)->default('🏆');
            $table->string('badge_type', 50)->default('bronze');
            $table->string('badge_color', 50)->default('#CD7F32');
            $table->string('badge_gradient')->default('linear-gradient(135deg, #CD7F32 0%, #8B4513 100%)');
            $table->string('criteria_type', 100);
            $table->integer('criteria_value');
            $table->string('category', 50);
            $table->integer('points')->default(10);
            $table->string('rarity', 20)->default('Common');
            $table->timestamps();

            $table->index('category');
            $table->index('criteria_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
