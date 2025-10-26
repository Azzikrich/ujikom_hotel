<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('hotels')->insert([
            [
                'id_user' => 1,
                'nama_hotel' => 'Grand Luxury Hotel Jakarta',
                'alamat' => 'Jl. Sudirman No. 123',
                'kota' => 'Jakarta',
                'bintang' => 5,
                'deskripsi' => 'Hotel mewah dengan fasilitas lengkap di jantung kota Jakarta. Menawarkan pengalaman menginap yang tak terlupakan dengan pelayanan terbaik.',
                'gambar_hotel' => 'images/444bb2a7bf37d82c76a26fa004acaf02.jpg',
                'is_verified' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 1,
                'nama_hotel' => 'Hotel Santika Bandung',
                'alamat' => 'Jl. Asia Afrika No. 45',
                'kota' => 'Bandung',
                'bintang' => 4,
                'deskripsi' => 'Hotel nyaman di pusat kota Bandung dengan akses mudah ke berbagai tempat wisata dan pusat perbelanjaan.',
                'gambar_hotel' => 'images/444bb2a7bf37d82c76a26fa004acaf02.jpg',
                'is_verified' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 1,
                'nama_hotel' => 'Bali Beach Resort',
                'alamat' => 'Jl. Pantai Kuta No. 88',
                'kota' => 'Bali',
                'bintang' => 5,
                'deskripsi' => 'Resort tepi pantai dengan pemandangan laut yang menakjubkan. Dilengkapi dengan spa, kolam renang, dan berbagai aktivitas pantai.',
                'gambar_hotel' => 'images/444bb2a7bf37d82c76a26fa004acaf02.jpg',
                'is_verified' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
