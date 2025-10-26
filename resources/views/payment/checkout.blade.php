@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold mb-6">Pembayaran Reservasi</h2>
            
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-3">Detail Reservasi</h3>
                <div class="bg-gray-50 p-4 rounded">
                    <p><strong>Kode Booking:</strong> {{ $reservasi->kode_booking }}</p>
                    <p><strong>Hotel:</strong> {{ $reservasi->kamar->hotel->nama_hotel }}</p>
                    <p><strong>Kamar:</strong> {{ $reservasi->kamar->nama_kamar }}</p>
                    <p><strong>Check-in:</strong> {{ $reservasi->tanggal_checkin->format('d/m/Y') }}</p>
                    <p><strong>Check-out:</strong> {{ $reservasi->tanggal_checkout->format('d/m/Y') }}</p>
                    <p><strong>Durasi:</strong> {{ $reservasi->durasi }} malam</p>
                    <p><strong>Jumlah Tamu:</strong> {{ $reservasi->jumlah_tamu }} orang</p>
                    <p><strong>Total:</strong> {{ $reservasi->total_harga_format }}</p>
                </div>
            </div>

            <button id="pay-button" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-200">
                Bayar Sekarang
            </button>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
document.getElementById('pay-button').onclick = function(){
    snap.pay('{{ $snapToken }}', {
        onSuccess: function(result){
            alert("Pembayaran berhasil!");
            window.location.href = "{{ route('reservasi.index') }}";
        },
        onPending: function(result){
            alert("Menunggu pembayaran!");
            window.location.href = "{{ route('reservasi.index') }}";
        },
        onError: function(result){
            alert("Pembayaran gagal!");
        }
    });
};
</script>
@endsection