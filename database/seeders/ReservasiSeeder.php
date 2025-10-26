<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('reservasis')->insert([
            [
                'id_user' => 3, // customer
                'id_kamar' => 1,
                'id_hotel' => 1,
                'tanggal_checkin' => '2025-10-01',
                'tanggal_checkout' => '2025-10-03',
                'status_reservasi' => 'konfirmasi',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
