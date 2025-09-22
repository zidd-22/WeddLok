<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('venues') && !Schema::hasColumn('venues', 'harga')) {
            Schema::table('venues', function (Blueprint $table) {
                $table->decimal('harga', 15, 2)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('venues') && Schema::hasColumn('venues', 'harga')) {
            Schema::table('venues', function (Blueprint $table) {
                $table->dropColumn('harga');
            });
        }
    }
};
