@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-8">
            {{-- Header --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Detail Reservasi</h1>
                    <p class="text-gray-600">Kode Booking: <span class="font-semibold">{{ $reservasi->kode_booking }}</span></p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                        Lunas
                    </span>
                </div>
            </div>

            {{-- Hotel Info --}}
            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Informasi Hotel</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Nama Hotel</label>
                            <p class="text-gray-800 font-semibold">{{ $reservasi->kamar->hotel->nama_hotel }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Alamat</label>
                            <p class="text-gray-800">{{ $reservasi->kamar->hotel->alamat }}, {{ $reservasi->kamar->hotel->kota }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Tipe Kamar</label>
                            <p class="text-gray-800 font-semibold">{{ $reservasi->kamar->tipe_kamar }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Detail Reservasi</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Tanggal Check-in</label>
                            <p class="text-gray-800 font-semibold">{{ $reservasi->tanggal_checkin->format('d F Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Tanggal Check-out</label>
                            <p class="text-gray-800 font-semibold">{{ $reservasi->tanggal_checkout->format('d F Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Durasi Menginap</label>
                            <p class="text-gray-800">{{ $reservasi->tanggal_checkin->diffInDays($reservasi->tanggal_checkout) }} malam</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Jumlah Tamu</label>
                            <p class="text-gray-800">{{ $reservasi->jumlah_tamu }} orang</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment Info --}}
            <div class="border-t border-gray-200 pt-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Rincian Pembayaran</h2>
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harga per malam</span>
                            <span class="text-gray-800">Rp {{ number_format($reservasi->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah malam</span>
                            <span class="text-gray-800">{{ $reservasi->tanggal_checkin->diffInDays($reservasi->tanggal_checkout) }} malam</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-800">Rp {{ number_format($reservasi->harga * $reservasi->tanggal_checkin->diffInDays($reservasi->tanggal_checkout), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pajak & Service (11%)</span>
                            <span class="text-gray-800">Rp {{ number_format($reservasi->total_harga - ($reservasi->harga * $reservasi->tanggal_checkin->diffInDays($reservasi->tanggal_checkout)), 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-gray-300 pt-3">
                            <div class="flex justify-between">
                                <span class="text-lg font-semibold text-gray-800">Total Dibayar</span>
                                <span class="text-lg font-bold text-emerald-600">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Additional Info --}}
            @if($reservasi->catatan)
            <div class="border-t border-gray-200 pt-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Catatan Khusus</h2>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-blue-800">{{ $reservasi->catatan }}</p>
                </div>
            </div>
            @endif

            {{-- Actions --}}
            <div class="border-t border-gray-200 pt-8 flex gap-4">
                <a href="{{ route('reservasi.index') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition">
                    Kembali ke Reservasi
                </a>
                <button onclick="window.print()" 
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-medium transition">
                    Cetak Voucher
                </button>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        background: white !important;
    }
    
    .container {
        max-width: none !important;
        margin: 0 !important;
        padding: 20px !important;
    }
}
</style>
@endsection