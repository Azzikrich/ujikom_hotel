@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Reservasi Saya</h1>

    @if($reservasis->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">Belum ada reservasi</p>
            <a href="/" class="mt-4 inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                Cari Hotel
            </a>
        </div>
    @else
        <div class="grid gap-6">
            @foreach($reservasis as $reservasi)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-xl font-semibold">{{ $reservasi->kamar->hotel->nama_hotel }}</h3>
                            <p class="text-gray-600">{{ $reservasi->kamar->nama_kamar }}</p>
                            <p class="text-sm text-gray-500">Kode: {{ $reservasi->kode_booking }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            @if($reservasi->status == 'menunggu_pembayaran') bg-yellow-100 text-yellow-800
                            @elseif($reservasi->status == 'lunas' || $reservasi->status == 'dikonfirmasi') bg-green-100 text-green-800
                            @elseif($reservasi->status == 'dibatalkan') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            @if($reservasi->status == 'lunas' || $reservasi->status == 'dikonfirmasi')
                                Lunas
                            @else
                                {{ ucfirst(str_replace('_', ' ', $reservasi->status)) }}
                            @endif
                        </span>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <p><strong>Check-in:</strong> {{ $reservasi->tanggal_checkin->format('d/m/Y') }}</p>
                            <p><strong>Check-out:</strong> {{ $reservasi->tanggal_checkout->format('d/m/Y') }}</p>
                            <p><strong>Durasi:</strong> {{ $reservasi->durasi }} malam</p>
                        </div>
                        <div>
                            <p><strong>Tamu:</strong> {{ $reservasi->jumlah_tamu }} orang</p>
                            <p><strong>Total:</strong> {{ $reservasi->total_harga_format }}</p>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        @if($reservasi->status == 'menunggu_pembayaran')
                            <button onclick="payNow('{{ $reservasi->snap_token ?? '' }}', '{{ $reservasi->id_reservasi }}')"
                                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Bayar Sekarang
                            </button>
                        @elseif($reservasi->status == 'lunas' || $reservasi->status == 'dikonfirmasi')
                            <a href="{{ route('reservasi.detail', $reservasi->id_reservasi) }}"
                               class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">
                                Lihat Detail
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
function payNow(snapToken, reservasiId) {
    if (!snapToken) {
        // Generate snap token first
        fetch(`/payment/${reservasiId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.snap_token) {
                openSnapPayment(data.snap_token, reservasiId);
            } else {
                alert('Gagal memuat pembayaran');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    } else {
        openSnapPayment(snapToken, reservasiId);
    }
}

function openSnapPayment(snapToken, reservasiId) {
    snap.pay(snapToken, {
        onSuccess: function(result) {
            console.log('Payment success:', result);
            // Update status using reservasi ID
            fetch(`/payment/update-status/${reservasiId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Update status response:', data);
                alert('Pembayaran berhasil!');
                location.reload();
            })
            .catch(error => {
                console.error('Error updating status:', error);
                alert('Pembayaran berhasil, tapi status belum terupdate. Silakan refresh halaman.');
                location.reload();
            });
        },
        onPending: function(result) {
            alert('Menunggu pembayaran!');
            location.reload();
        },
        onError: function(result) {
            alert('Pembayaran gagal!');
        }
    });
}
</script>