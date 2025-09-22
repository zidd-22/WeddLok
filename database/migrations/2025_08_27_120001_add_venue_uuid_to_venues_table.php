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
        if (!Schema::hasColumn('venues', 'venue_uuid')) {
            Schema::table('venues', function (Blueprint $table) {
                $table->uuid('venue_uuid')->unique()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('venues', 'venue_uuid')) {
            Schema::table('venues', function (Blueprint $table) {
                $table->dropColumn('venue_uuid');
            });
        }
    }
};
