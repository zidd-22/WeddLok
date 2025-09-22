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
        Schema::create('venue_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            // App\\Models\\User maps to table 'login'
            $table->unsignedBigInteger('user_id');
            $table->unsignedTinyInteger('rating'); // 1..5
            $table->text('review')->nullable();
            $table->timestamps();

            $table->unique(['venue_id', 'user_id']);
            $table->foreign('user_id')->references('id')->on('login')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venue_ratings');
    }
};
