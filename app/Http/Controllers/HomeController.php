<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil hotel populer
        $hotels = Hotel::with(['kamars' => function($query) {
                $query->where('status', 'tersedia');
            }])
            ->where('is_verified', true)
            ->withCount(['kamars as kamar_tersedia_count' => function($query) {
                $query->where('status', 'tersedia');
            }])
            ->orderBy('kamar_tersedia_count', 'desc')
            ->limit(6)
            ->get();

        // Hitung statistik real dari database
        $stats = [
            'total_hotels' => Hotel::where('is_verified', true)->count(),
            'total_kamars' => Kamar::where('status', 'tersedia')->count(),
            'total_kota' => Hotel::distinct('kota')->count('kota'),
            'total_customers' => User::where('role', 'customer')->count(),
        ];

        return view('welcome', compact('hotels', 'stats'));
    }
}