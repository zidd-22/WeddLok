<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah kolom img_blob menjadi MEDIUMBLOB agar bisa menyimpan gambar lebih besar (~16MB)
        DB::statement('ALTER TABLE `venues` MODIFY `img_blob` MEDIUMBLOB NULL;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke BLOB standar (~64KB)
        DB::statement('ALTER TABLE `venues` MODIFY `img_blob` BLOB NULL;');
    }
};
