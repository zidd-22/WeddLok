<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Drop the existing foreign key (defaults to profiles_user_id_foreign)
            try {
                $table->dropForeign(['user_id']);
            } catch (\Throwable $e) {
                // Ignore if FK doesn't exist (fresh environments)
            }
            // Recreate FK pointing to the custom auth table 'login'
            $table->foreign('user_id')
                ->references('id')
                ->on('login')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            try {
                $table->dropForeign(['user_id']);
            } catch (\Throwable $e) {}
            // Restore to default users table (original mistaken reference)
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }
};
