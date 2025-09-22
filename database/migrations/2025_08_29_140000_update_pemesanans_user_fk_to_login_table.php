<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            // Hapus FK lama yang mengarah ke tabel users
            $table->dropForeign(['user_id']);
            // Tambahkan FK baru yang mengarah ke tabel login (sesuai model User)
            $table->foreign('user_id')->references('id')->on('login')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            // Kembalikan ke FK default users jika perlu rollback
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
