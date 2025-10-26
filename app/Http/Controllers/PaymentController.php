<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function createPayment($id)
    {
        $reservasi = Reservasi::with(['user', 'kamar.hotel'])->findOrFail($id);
        
        if ($reservasi->status !== 'menunggu_pembayaran') {
            if (request()->ajax()) {
                return response()->json(['error' => 'Reservasi tidak dapat dibayar'], 400);
            }
            return redirect()->back()->with('error', 'Reservasi tidak dapat dibayar');
        }

        try {
            $snapToken = $this->midtransService->createSnapToken($reservasi);
            $reservasi->update(['snap_token' => $snapToken]);
            
            if (request()->ajax()) {
                return response()->json(['snap_token' => $snapToken]);
            }
            
            // Ambil data search dari session untuk ditampilkan
            $searchData = session('search_data', []);
            
            return view('payment.checkout', compact('reservasi', 'snapToken', 'searchData'));
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['error' => 'Gagal membayaran: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Gagal membayaran: ' . $e->getMessage());
        }
    }

    public function callback(Request $request)
    {
        try {
            $notification = $this->midtransService->handleNotification();
            $reservasi = Reservasi::where('kode_booking', $notification['order_id'])->first();

            if (!$reservasi) {
                return response()->json(['status' => 'error', 'message' => 'Reservasi tidak ditemukan'], 404);
            }

            if ($notification['transaction_status'] == 'settlement') {
                $reservasi->update([
                    'status' => 'dikonfirmasi',
                    'metode_pembayaran' => 'midtrans',
                    'tanggal_bayar' => now()
                ]);
            } elseif (in_array($notification['transaction_status'], ['cancel', 'deny', 'expire'])) {
                $reservasi->update(['status' => 'dibatalkan']);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function updateStatus(Request $request)
    {
        \Log::info('Update status called', $request->all());
        
        try {
            $reservasi = Reservasi::where('kode_booking', $request->order_id)->first();
            \Log::info('Reservasi found: ' . ($reservasi ? 'ID: ' . $reservasi->id_reservasi . ', Kode: ' . $reservasi->kode_booking : 'null'));

            if (!$reservasi) {
                \Log::error('Reservasi not found for order_id: ' . $request->order_id);
                return response()->json(['status' => 'error', 'message' => 'Reservasi tidak ditemukan'], 404);
            }

            $reservasi->update([
                'status' => 'dikonfirmasi',
                'metode_pembayaran' => 'midtrans',
                'tanggal_bayar' => now()
            ]);
            
            \Log::info('Status updated successfully for reservasi: ' . $reservasi->id_reservasi);
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            \Log::error('Error updating status: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function updateStatusById(Request $request, $id)
    {
        try {
            $reservasi = Reservasi::findOrFail($id);
            
            $reservasi->update([
                'status' => 'dikonfirmasi',
                'metode_pembayaran' => 'midtrans',
                'tanggal_bayar' => now()
            ]);
            
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}