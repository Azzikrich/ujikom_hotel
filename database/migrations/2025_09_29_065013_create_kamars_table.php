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
        Schema::create('kamars', function (Blueprint $table) {
            $table->id('id_kamar');
            $table->unsignedBigInteger('id_hotel');
            $table->unsignedBigInteger('id_user')->nullable();
            $table->string('nomor_kamar');
            $table->string('tipe_kamar');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->enum('status', ['tersedia', 'dipesan', 'tidak_tersedia', 'maintenance'])->default('tersedia');
            
            // Field tambahan untuk detail kamar
            $table->integer('kapasitas')->default(2);
            $table->string('ukuran_kamar', 20)->nullable();
            $table->string('tipe_bed', 50)->nullable();
            $table->json('fasilitas')->nullable();
            
            $table->timestamps();

            // Foreign key constraints - SESUAIKAN dengan struktur users Anda
            $table->foreign('id_hotel')->references('id_hotel')->on('hotels')->onDelete('cascade');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('set null'); // Diperbaiki
            
            // Unique constraint
            $table->unique(['id_hotel', 'nomor_kamar']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
