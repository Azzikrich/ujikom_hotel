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
        Schema::create('laporan_keuangans', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->unsignedBigInteger('id_hotel');
            $table->decimal('total_pemasukan', 15, 2)->default(0);
            $table->string('periode'); // contoh: "Oktober 2025"
            $table->timestamps();

            $table->foreign('id_hotel')->references('id_hotel')->on('hotels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_keuangans');
    }
};
