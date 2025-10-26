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
        Schema::table('reservasis', function (Blueprint $table) {
            $table->string('kode_booking')->unique()->after('id_reservasi');
            $table->decimal('total_harga', 12, 2)->after('harga');
            $table->integer('jumlah_tamu')->default(1)->after('total_harga');
            $table->json('detail_tamu')->nullable()->after('jumlah_tamu');
            $table->string('snap_token')->nullable()->after('detail_tamu');
            $table->text('catatan')->nullable()->after('snap_token');
            $table->dropColumn('status');
        });
        
        Schema::table('reservasis', function (Blueprint $table) {
            $table->enum('status', ['menunggu_pembayaran', 'dikonfirmasi', 'dibatalkan', 'selesai'])
                  ->default('menunggu_pembayaran')
                  ->after('catatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn([
                'kode_booking',
                'total_harga', 
                'jumlah_tamu',
                'detail_tamu',
                'snap_token',
                'catatan',
                'status'
            ]);
        });
        
        Schema::table('reservasis', function (Blueprint $table) {
            $table->enum('status', ['pending', 'lunas', 'batal'])->default('pending');
        });
    }
};
