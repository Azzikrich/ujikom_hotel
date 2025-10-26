<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KamarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kamars = [
            // Hotel 1 - Grand Luxury Hotel Jakarta
            ['id_hotel' => 1, 'nomor_kamar' => '101', 'tipe_kamar' => 'Deluxe Room', 'harga' => 750000, 'status' => 'tersedia'],
            ['id_hotel' => 1, 'nomor_kamar' => '102', 'tipe_kamar' => 'Deluxe Room', 'harga' => 750000, 'status' => 'tersedia'],
            ['id_hotel' => 1, 'nomor_kamar' => '103', 'tipe_kamar' => 'Deluxe Room', 'harga' => 750000, 'status' => 'tersedia'],
            ['id_hotel' => 1, 'nomor_kamar' => '201', 'tipe_kamar' => 'Executive Suite', 'harga' => 1200000, 'status' => 'tersedia'],
            ['id_hotel' => 1, 'nomor_kamar' => '202', 'tipe_kamar' => 'Executive Suite', 'harga' => 1200000, 'status' => 'tersedia'],
            ['id_hotel' => 1, 'nomor_kamar' => '301', 'tipe_kamar' => 'Presidential Suite', 'harga' => 2500000, 'status' => 'tersedia'],
            
            // Hotel 2 - Hotel Santika Bandung
            ['id_hotel' => 2, 'nomor_kamar' => '101', 'tipe_kamar' => 'Standard Room', 'harga' => 450000, 'status' => 'tersedia'],
            ['id_hotel' => 2, 'nomor_kamar' => '102', 'tipe_kamar' => 'Standard Room', 'harga' => 450000, 'status' => 'tersedia'],
            ['id_hotel' => 2, 'nomor_kamar' => '103', 'tipe_kamar' => 'Standard Room', 'harga' => 450000, 'status' => 'tersedia'],
            ['id_hotel' => 2, 'nomor_kamar' => '201', 'tipe_kamar' => 'Superior Room', 'harga' => 650000, 'status' => 'tersedia'],
            ['id_hotel' => 2, 'nomor_kamar' => '202', 'tipe_kamar' => 'Superior Room', 'harga' => 650000, 'status' => 'tersedia'],
            
            // Hotel 3 - Bali Beach Resort
            ['id_hotel' => 3, 'nomor_kamar' => '101', 'tipe_kamar' => 'Ocean View Room', 'harga' => 850000, 'status' => 'tersedia'],
            ['id_hotel' => 3, 'nomor_kamar' => '102', 'tipe_kamar' => 'Ocean View Room', 'harga' => 850000, 'status' => 'tersedia'],
            ['id_hotel' => 3, 'nomor_kamar' => '103', 'tipe_kamar' => 'Ocean View Room', 'harga' => 850000, 'status' => 'tersedia'],
            ['id_hotel' => 3, 'nomor_kamar' => '201', 'tipe_kamar' => 'Beach Villa', 'harga' => 1500000, 'status' => 'tersedia'],
            ['id_hotel' => 3, 'nomor_kamar' => '202', 'tipe_kamar' => 'Beach Villa', 'harga' => 1500000, 'status' => 'tersedia'],
        ];

        foreach ($kamars as $kamar) {
            DB::table('kamars')->insert(array_merge($kamar, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
