<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasis = Reservasi::with(['kamar.hotel'])
            ->where('id_user', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('reservasi.index', compact('reservasis'));
    }

    public function create($id)
    {
        $kamar = Kamar::with('hotel')->findOrFail($id);
        
        // Ambil data search dari session
        $searchData = session('search_data', [
            'check_in' => now()->format('Y-m-d'),
            'check_out' => now()->addDays(1)->format('Y-m-d'),
            'guests' => 1
        ]);
        
        return view('reservasi.create', compact('kamar', 'searchData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kamar' => 'required|exists:kamars,id_kamar',
            'check_in' => 'required|date|after:yesterday',
            'check_out' => 'required|date|after:check_in',
            'jumlah_tamu' => 'required|integer|min:1',
            'catatan' => 'nullable|string'
        ]);
        
        // Additional validation: checkout must be at least 1 day after check-in
        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);
        
        if ($checkOut->diffInDays($checkIn) < 1) {
            return back()->withErrors(['check_out' => 'Tanggal check-out harus minimal 1 hari setelah tanggal check-in.'])->withInput();
        }

        $kamar = Kamar::with('hotel')->findOrFail($request->id_kamar);
        
        // Cek ketersediaan kamar
        if ($kamar->status !== 'tersedia') {
            return back()->with('error', 'Kamar tidak tersedia untuk dipesan.');
        }

        // Hitung total harga
        $durasi = \Carbon\Carbon::parse($request->check_in)
            ->diffInDays($request->check_out);
        $subtotal = $kamar->harga * $durasi;
        $pajak = $subtotal * 0.11; // 11% pajak & service
        $total_harga = $subtotal + $pajak;

        // Buat reservasi
        $reservasi = Reservasi::create([
            'id_user' => auth()->id(),
            'id_kamar' => $request->id_kamar,
            'tanggal_checkin' => $request->check_in,
            'tanggal_checkout' => $request->check_out,
            'harga' => $kamar->harga,
            'total_harga' => $total_harga,
            'jumlah_tamu' => $request->jumlah_tamu,
            'status' => 'menunggu_pembayaran',
            'kode_booking' => Reservasi::generateKodeBooking(),
            'catatan' => $request->catatan
        ]);

        // Update status kamar
        $kamar->update(['status' => 'dipesan']);

        return redirect()->route('payment.create', $reservasi->id_reservasi);
    }

    public function detail($id)
    {
        $reservasi = Reservasi::with(['kamar.hotel'])
            ->where('id_reservasi', $id)
            ->where('id_user', auth()->id())
            ->firstOrFail();
        
        return view('reservasi.detail', compact('reservasi'));
    }
}