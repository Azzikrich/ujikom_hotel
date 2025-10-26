<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamars';
    protected $primaryKey = 'id_kamar';

    protected $fillable = [
        'id_hotel',
        'id_user',
        'nomor_kamar',
        'tipe_kamar',
        'deskripsi',
        'harga',
        'status',
        'kapasitas',
        'ukuran_kamar',
        'tipe_bed',
        'fasilitas',
        'gambar_kamar',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'kapasitas' => 'integer',
        'fasilitas' => 'array',
    ];

    // Relasi ke Hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'id_hotel', 'id_hotel');
    }

    // Relasi ke User (jika diperlukan)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Helper: URL gambar kamar
    public function getGambarUrlAttribute()
    {
        return $this->gambar_kamar 
            ? asset('storage/' . $this->gambar_kamar) 
            : asset('images/default-room.jpg');
    }

    // Helper: Format harga
    public function getHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Helper: Status badge color
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'tersedia' => 'green',
            'dipesan' => 'blue',
            'tidak_tersedia' => 'red',
            'maintenance' => 'yellow',
            default => 'gray',
        };
    }

    // Helper: Status text
    public function getStatusTextAttribute()
    {
        return match($this->status) {
            'tersedia' => 'Tersedia',
            'dipesan' => 'Dipesan',
            'tidak_tersedia' => 'Tidak Tersedia',
            'maintenance' => 'Maintenance',
            default => 'Unknown',
        };
    }
}