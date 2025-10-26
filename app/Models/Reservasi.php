<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasis';
    protected $primaryKey = 'id_reservasi';

    protected $fillable = [
        'id_user',
        'id_kamar',
        'tanggal_checkin',
        'tanggal_checkout',
        'harga',
        'status',
        'metode_pembayaran',
        'tanggal_bayar',
        'kode_booking',
        'jumlah_tamu',
        'total_harga',
        'detail_tamu',
        'snap_token',
        'catatan'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'tanggal_checkin' => 'date',
        'tanggal_checkout' => 'date',
        'tanggal_bayar' => 'date',
        'detail_tamu' => 'array'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Relasi ke Kamar
    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    // Relasi ke Hotel melalui Kamar
    public function hotel()
    {
        return $this->hasOneThrough(Hotel::class, Kamar::class, 'id_kamar', 'id_hotel', 'id_kamar', 'id_hotel');
    }

    // Accessor untuk durasi menginap
    public function getDurasiAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal_checkin)
            ->diffInDays($this->tanggal_checkout);
    }

    // Accessor untuk total harga format
    public function getTotalHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    // Scope untuk reservasi aktif
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['menunggu_pembayaran', 'dikonfirmasi', 'check_in']);
    }

    // Method untuk generate kode booking
    public static function generateKodeBooking()
    {
        do {
            $kode = 'HTL-' . strtoupper(\Illuminate\Support\Str::random(8));
        } while (self::where('kode_booking', $kode)->exists());

        return $kode;
    }
}