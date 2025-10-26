<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminKamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::with('hotel')->latest()->get();
        return view('admin.kamar.index', compact('kamars'));
    }

    public function create()
    {
        $hotels = Hotel::all();
        return view('admin.kamar.create', compact('hotels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_hotel' => 'required|exists:hotels,id_hotel',
            'nomor_kamar' => 'required|string|max:50',
            'tipe_kamar' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'ukuran_kamar' => 'nullable|string|max:20',
            'tipe_bed' => 'nullable|string|max:50',
            'fasilitas' => 'nullable|array',
            'gambar_kamar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Cek nomor kamar tidak duplikat di hotel yang sama
        $exists = Kamar::where('id_hotel', $request->id_hotel)
                       ->where('nomor_kamar', $request->nomor_kamar)
                       ->exists();
        
        if ($exists) {
            return back()->withErrors(['nomor_kamar' => 'Nomor kamar sudah ada di hotel ini!'])->withInput();
        }

        // Upload gambar jika ada
        if ($request->hasFile('gambar_kamar')) {
            $validated['gambar_kamar'] = $request->file('gambar_kamar')->store('kamars', 'public');
        }

        // Convert fasilitas array to JSON
        if ($request->has('fasilitas')) {
            $validated['fasilitas'] = json_encode($request->fasilitas);
        }

        Kamar::create($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        $hotels = Hotel::all();
        return view('admin.kamar.edit', compact('kamar', 'hotels'));
    }

    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

        $validated = $request->validate([
            'id_hotel' => 'required|exists:hotels,id_hotel',
            'nomor_kamar' => 'required|string|max:50',
            'tipe_kamar' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipesan,tidak_tersedia,maintenance',
            'kapasitas' => 'required|integer|min:1',
            'ukuran_kamar' => 'nullable|string|max:20',
            'tipe_bed' => 'nullable|string|max:50',
            'fasilitas' => 'nullable|array',
            'gambar_kamar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Cek nomor kamar tidak duplikat (kecuali kamar ini sendiri)
        $exists = Kamar::where('id_hotel', $request->id_hotel)
                       ->where('nomor_kamar', $request->nomor_kamar)
                       ->where('id_kamar', '!=', $id)
                       ->exists();
        
        if ($exists) {
            return back()->withErrors(['nomor_kamar' => 'Nomor kamar sudah ada di hotel ini!'])->withInput();
        }

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar_kamar')) {
            if ($kamar->gambar_kamar) {
                Storage::disk('public')->delete($kamar->gambar_kamar);
            }
            $validated['gambar_kamar'] = $request->file('gambar_kamar')->store('kamars', 'public');
        }

        // Convert fasilitas array to JSON
        if ($request->has('fasilitas')) {
            $validated['fasilitas'] = json_encode($request->fasilitas);
        }

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);

        // Hapus gambar jika ada
        if ($kamar->gambar_kamar) {
            Storage::disk('public')->delete($kamar->gambar_kamar);
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil dihapus!');
    }
}