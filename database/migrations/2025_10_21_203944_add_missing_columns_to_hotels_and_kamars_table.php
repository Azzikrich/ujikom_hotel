<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom di hotels
        Schema::table('hotels', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->nullable()->after('id_hotel');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('set null');
        });

        // Hapus id_user dari kamars & tambah gambar_kamar
        Schema::table('kamars', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropColumn('id_user');
            $table->string('gambar_kamar')->nullable()->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropColumn('id_user');
        });

        Schema::table('kamars', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->nullable();
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('set null');
            $table->dropColumn('gambar_kamar');
        });
    }
};