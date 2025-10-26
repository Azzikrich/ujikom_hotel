<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\Kamar;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::with(['kamars' => function($query) {
                $query->where('status', 'tersedia');
            }])
            ->where('is_verified', true)
            ->get();
            
        return view('hotels.index', compact('hotels'));
    }

    public function allHotels()
    {
        $hotels = Hotel::with(['kamars' => function($query) {
                $query->where('status', 'tersedia');
            }])
            ->where('is_verified', true)
            ->get()
            ->groupBy('kota');

        return view('all-hotels', compact('hotels'));
    }

    public function show($id, Request $request)
    {
        $hotel = Hotel::with(['kamars' => function($query) {
                $query->where('status', 'tersedia');
            }])
            ->findOrFail($id);

        // Update session dengan data dari URL jika ada
        if ($request->has(['check_in', 'check_out', 'guests'])) {
            $currentSearchData = session('search_data', []);
            session([
                'search_data' => array_merge($currentSearchData, [
                    'check_in' => $request->check_in,
                    'check_out' => $request->check_out,
                    'guests' => $request->guests
                ])
            ]);
        }

        // Group kamar by tipe_kamar
        $tipeKamar = $hotel->kamars->groupBy('tipe_kamar');

        return view('hotels.show', compact('hotel', 'tipeKamar'));
    }

    public function search(Request $request)
    {
        // Validasi input
        $request->validate([
            'location' => 'required|string|max:255',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'rooms' => 'required|integer|min:1',
            'guests' => 'required|integer|min:1'
        ]);

        // Simpan data search dalam session
        session([
            'search_data' => [
                'location' => $request->location,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'rooms' => $request->rooms,
                'guests' => $request->guests
            ]
        ]);

        return redirect()->route('results');
    }

    public function results()
    {
        $searchData = session('search_data', [
            'location' => 'Bandung',
            'check_in' => now()->format('Y-m-d'),
            'check_out' => now()->addDays(1)->format('Y-m-d'),
            'rooms' => 1,
            'guests' => 1
        ]);

        // Query hotels berdasarkan pencarian
        $hotels = Hotel::with(['kamars' => function($query) {
                $query->where('status', 'tersedia');
            }])
            ->where('is_verified', true)
            ->where(function($query) use ($searchData) {
                $query->where('kota', 'like', '%' . $searchData['location'] . '%')
                      ->orWhere('nama_hotel', 'like', '%' . $searchData['location'] . '%');
            })
            ->get();

        return view('results', compact('hotels', 'searchData'));
    }
}