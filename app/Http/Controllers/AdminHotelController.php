<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminHotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::with('kamars')->withCount('kamars')->get();
        return view('admin.index', compact('hotels'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'kota' => 'required|string|max:255',
            'bintang' => 'required|in:1,2,3,4,5',
            'deskripsi' => 'nullable|string',
            'gambar_hotel' => 'nullable',
        ]);

        // Upload gambar jika ada
        if ($request->hasFile('gambar_hotel')) {
            $validated['gambar_hotel'] = $request->file('gambar_hotel')->store('hotels', 'public');
        }

        // Set admin yang menambahkan hotel
        $validated['id_user'] = auth()->id();

        Hotel::create($validated);

        return redirect()->route('admin.hotel.index')->with('success', 'Hotel berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        return view('admin.edit', compact('hotel'));
    }

    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);

        $validated = $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'kota' => 'required|string|max:255',
            'bintang' => 'required|in:1,2,3,4,5',
            'deskripsi' => 'nullable|string',
            'gambar_hotel' => 'nullable',
        ]);

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar_hotel')) {
            if ($hotel->gambar_hotel) {
                Storage::disk('public')->delete($hotel->gambar_hotel);
            }
            $validated['gambar_hotel'] = $request->file('gambar_hotel')->store('hotels', 'public');
        }

        $hotel->update($validated);

        return redirect()->route('admin.hotel.index')->with('success', 'Data hotel berhasil diperbarui!');
    }

    public function destroy(Hotel $hotel)
    {
        Log::info('Destroy method called for hotel: ' . $hotel->id_hotel);

        if ($hotel->gambar_hotel) {
            Storage::disk('public')->delete($hotel->gambar_hotel);
        }

        $hotel->delete();

        return redirect()->route('admin.hotel.index')->with('success', 'Hotel berhasil dihapus!');
    }
}
