<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaporanKeuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('laporan_keuangans')->insert([
            [
                'id_hotel' => 1,
                'total_pemasukan' => 1500000,
                'periode' => 'September 2025',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
