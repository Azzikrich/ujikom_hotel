<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $table = 'hotels';
    protected $primaryKey = 'id_hotel';

    protected $fillable = [
        'id_user',
        'nama_hotel',
        'alamat',
        'kota',
        'bintang',
        'deskripsi',
        'gambar_hotel',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    // Relasi ke User (Admin yang mengelola)
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke Kamar
    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'id_hotel', 'id_hotel');
    }

    // Helper: Jumlah kamar tersedia
    public function kamarTersedia()
    {
        return $this->kamars()->where('status', 'tersedia')->count();
    }

    // Helper: URL gambar hotel
    public function getGambarUrlAttribute()
    {
        return $this->gambar_hotel 
            ? asset('storage/' . $this->gambar_hotel) 
            : asset('images/default-hotel.jpg');
    }
}