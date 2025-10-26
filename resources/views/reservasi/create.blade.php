@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Reservasi Kamar</h1>

            <div class="grid md:grid-cols-2 gap-8">
                {{-- Detail Kamar --}}
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Detail Kamar</h2>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=200&fit=crop"
                            alt="{{ $kamar->tipe_kamar }}" class="w-full h-48 object-cover rounded-lg mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $kamar->tipe_kamar }}</h3>
                        <p class="text-gray-600 mb-2">{{ $kamar->hotel->nama_hotel }}</p>
                        <p class="text-gray-600 mb-4">{{ $kamar->deskripsi }}</p>

                        <div class="text-2xl font-bold text-emerald-600">
                            Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                            <span class="text-sm text-gray-500 font-normal">per malam</span>
                        </div>
                    </div>
                </div>

                {{-- Form Reservasi --}}
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Data Reservasi</h2>
                    <form action="{{ route('reservasi.store') }}" method="POST" id="reservasiForm">
                        @csrf
                        <input type="hidden" name="id_kamar" value="{{ $kamar->id_kamar }}">

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Check-in</label>
                                <input type="date" name="check_in" id="check_in" required
                                    value="{{ $searchData['check_in'] ?? '' }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Check-out</label>
                                <input type="date" name="check_out" id="check_out" required
                                    value="{{ $searchData['check_out'] ?? '' }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tamu</label>
                                <select name="jumlah_tamu" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    <option value="1" {{ ($searchData['guests'] ?? 1) == 1 ? 'selected' : '' }}>1 Tamu
                                    </option>
                                    <option value="2" {{ ($searchData['guests'] ?? 1) == 2 ? 'selected' : '' }}>2 Tamu
                                    </option>
                                    <option value="3" {{ ($searchData['guests'] ?? 1) == 3 ? 'selected' : '' }}>3 Tamu
                                    </option>
                                    <option value="4" {{ ($searchData['guests'] ?? 1) == 4 ? 'selected' : '' }}>4 Tamu
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Khusus
                                    (Opsional)</label>
                                <textarea name="catatan" rows="3"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    placeholder="Permintaan khusus atau catatan tambahan"></textarea>
                            </div>
                        </div>

                        {{-- Ringkasan Biaya --}}
                        <div class="mt-6 bg-gray-50 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-800 mb-3">Ringkasan Biaya</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span>Harga per malam</span>
                                    <span>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Jumlah malam</span>
                                    <span id="jumlah_malam">1 malam</span>
                                </div>
                                <hr class="my-2">
                                <div class="flex justify-between font-semibold text-lg">
                                    <span>Total</span>
                                    <span id="total_harga">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full mt-6 bg-emerald-600 hover:bg-emerald-700 text-white py-4 px-6 rounded-lg font-semibold text-lg transition">
                            Lanjut ke Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const hargaPerMalam = {{ $kamar->harga }};

        function hitungTotal() {
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out').value;

            if (checkIn && checkOut) {
                const tanggalCheckIn = new Date(checkIn);
                const tanggalCheckOut = new Date(checkOut);
                const selisihHari = Math.ceil((tanggalCheckOut - tanggalCheckIn) / (1000 * 60 * 60 * 24));

                if (selisihHari > 0) {
                    const total = hargaPerMalam * selisihHari;
                    document.getElementById('jumlah_malam').textContent = selisihHari + ' malam';
                    document.getElementById('total_harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
                }
            }
        }

        // Set minimum date
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('check_in').min = today;
        document.getElementById('check_out').min = today;

        // Event listeners
        document.getElementById('check_in').addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            checkInDate.setDate(checkInDate.getDate() + 1);
            document.getElementById('check_out').min = checkInDate.toISOString().split('T')[0];
            hitungTotal();
        });

        document.getElementById('check_out').addEventListener('change', hitungTotal);

        // Hitung total saat halaman dimuat jika sudah ada tanggal
        document.addEventListener('DOMContentLoaded', function() {
            hitungTotal();
        });
    </script>
@endsection 