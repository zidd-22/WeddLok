<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Buat tabel profiles jika belum ada
        if (!Schema::hasTable('profiles')) {
            Schema::create('profiles', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('full_name')->nullable();
                $table->string('phone')->nullable();
                $table->date('birth_date')->nullable();
                $table->string('address')->nullable();
                $table->string('bio')->nullable();
                $table->string('avatar')->nullable();
                $table->unsignedInteger('total_booking')->default(0);
                $table->unsignedInteger('favorite_count')->default(0);
                $table->decimal('total_spent', 15, 2)->default(0);
                $table->string('member_status')->default('New Member');
                $table->timestamps();

                // Hubungkan ke tabel login (bukan users)
                $table->foreign('user_id')
                    ->references('id')
                    ->on('login')
                    ->onDelete('cascade');
            });
        } else {
            // Pastikan kolom avatar tersedia
            if (!Schema::hasColumn('profiles', 'avatar')) {
                Schema::table('profiles', function (Blueprint $table) {
                    $table->string('avatar')->nullable()->after('bio');
                });
            }

            // Pastikan FK mengarah ke tabel login
            Schema::table('profiles', function (Blueprint $table) {
                // Hapus FK lama jika ada (nama FK tidak diketahui, gunakan by column)
                try { $table->dropForeign(['user_id']); } catch (\Throwable $e) {}

                // Buat FK ke login.id
                $table->foreign('user_id')
                    ->references('id')
                    ->on('login')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        // Revert seminimal mungkin tanpa menghapus data pengguna
        if (Schema::hasTable('profiles')) {
            Schema::table('profiles', function (Blueprint $table) {
                // Kembalikan FK ke tabel users (fallback umum)
                try { $table->dropForeign(['user_id']); } catch (\Throwable $e) {}
                try {
                    $table->foreign('user_id')
                        ->references('id')
                        ->on('users')
                        ->onDelete('cascade');
                } catch (\Throwable $e) {}
                // Kolom avatar sengaja tidak dihapus untuk mencegah kehilangan data
            });
        }
    }
};
