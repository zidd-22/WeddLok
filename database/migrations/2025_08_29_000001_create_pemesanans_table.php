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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();

            $table->string('nama');
            $table->string('telepon');
            $table->string('email');

            $table->date('tanggal_acara');
            $table->time('waktu_acara');
            $table->unsignedInteger('jumlah_tamu');

            $table->string('ktp')->nullable(); // path file KTP yang diupload (storage/public)
            $table->enum('paket', ['Regular', 'Standard', 'Premium']);
            $table->enum('metode_pembayaran', ['BCA', 'Mandiri', 'BNI', 'BRI']);
            $table->decimal('total_harga', 15, 2);

            $table->string('status')->default('pending');
            $table->timestamps();

            // Hindari double booking pada tanggal yang sama untuk venue yang sama
            $table->unique(['venue_id', 'tanggal_acara'], 'unique_venue_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
