@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <section class="relative h-screen">
        <img src="{{ asset('storage/images/444bb2a7bf37d82c76a26fa004acaf02.jpg') }}" alt="Hotel Banner"
            class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/80"></div>
        <div class="relative h-full flex flex-col justify-center items-center text-center text-white px-4">
            <h1 class="text-6xl md:text-7xl font-bold mb-6 animate-fade-in-down">
                Selamat Datang di <span class="text-emerald-400">HotelEase</span>
            </h1>
            <p class="text-xl md:text-2xl max-w-3xl mb-8 text-gray-200 animate-fade-in-up">
                Nikmati kenyamanan dan kemewahan di hotel terbaik kami.<br>
                Fasilitas modern, lokasi strategis, dan pelayanan ramah menanti Anda.
            </p>
            {{-- Search Form --}}
            <div class="w-full max-w-6xl mx-auto animate-fade-in">
                <div class="bg-white rounded-2xl shadow-2xl p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Cari Hotel Impian Anda</h2>

                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form action="{{ route('hotels.search') }}" method="POST" id="searchForm"
                        enctype="application/x-www-form-urlencoded">
                        @csrf
                        <input type="hidden" name="_method" value="POST">
                        <div class="grid md:grid-cols-5 gap-4">
                            {{-- Kota / Lokasi --}}
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2 text-left">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Kota atau Hotel
                                </label>
                                <input type="text" name="location" id="location"
                                    placeholder="Masukkan kota atau nama hotel" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-gray-800">
                            </div>
                            {{-- Check-in --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 text-left">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Check In
                                </label>
                                <input type="date" name="check_in" id="check_in" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-gray-800">
                            </div>
                            {{-- Check-out --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 text-left">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Check Out
                                </label>
                                <input type="date" name="check_out" id="check_out" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-gray-800">
                            </div>
                            {{-- Rooms & Guests --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2 text-left">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    Kamar & Tamu
                                </label>
                                <button type="button" onclick="toggleRoomGuestModal()"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-gray-800 text-left bg-white">
                                    <span id="roomGuestText">1 Kamar, 1 Tamu</span>
                                </button>
                                <input type="hidden" name="rooms" id="rooms" value="1">
                                <input type="hidden" name="guests" id="guests" value="1">
                            </div>
                        </div>

                        {{-- Search Button --}}
                        <div class="mt-6">
                            <button type="submit"
                                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-4 px-6 rounded-lg font-semibold text-lg transition transform hover:scale-100 shadow-lg">
                                Cari Hotel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Room & Guest Modal --}}
    <div id="roomGuestModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">Pilih Kamar & Tamu</h3>
                <button onclick="toggleRoomGuestModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Rooms --}}
            <div class="mb-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="font-medium text-gray-800">Kamar</span>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="updateRoomCount(-1)"
                            class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                            </svg>
                        </button>
                        <span id="roomCount" class="text-lg font-semibold w-8 text-center">1</span>
                        <button type="button" onclick="updateRoomCount(1)"
                            class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Guests --}}
            <div class="mb-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="font-medium text-gray-800">Tamu</span>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="updateGuestCount(-1)"
                            class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                            </svg>
                        </button>
                        <span id="guestCount" class="text-lg font-semibold w-8 text-center">1</span>
                        <button type="button" onclick="updateGuestCount(1)"
                            class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3">
                <button type="button" onclick="toggleRoomGuestModal()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 py-3 px-4 rounded-lg font-semibold transition">
                    Batal
                </button>
                <button type="button" onclick="applyRoomGuestSettings()"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white py-3 px-4 rounded-lg font-semibold transition">
                    Terapkan
                </button>
            </div>
        </div>
    </div>

    <script>
        // Set minimum dates for check-in and check-out
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('check_in').min = today;
        document.getElementById('check_out').min = today;

        // Update check-out min date when check-in changes
        document.getElementById('check_in').addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            checkInDate.setDate(checkInDate.getDate() + 1);
            document.getElementById('check_out').min = checkInDate.toISOString().split('T')[0];
        });

        // Room & Guest Modal Functions
        let currentRooms = 1;
        let currentGuests = 1;

        function toggleRoomGuestModal() {
            const modal = document.getElementById('roomGuestModal');
            modal.classList.toggle('hidden');
        }

        function updateRoomCount(change) {
            currentRooms = Math.max(1, currentRooms + change);
            document.getElementById('roomCount').textContent = currentRooms;
        }

        function updateGuestCount(change) {
            currentGuests = Math.max(1, currentGuests + change);
            document.getElementById('guestCount').textContent = currentGuests;
        }

        function applyRoomGuestSettings() {
            document.getElementById('rooms').value = currentRooms;
            document.getElementById('guests').value = currentGuests;
            document.getElementById('roomGuestText').textContent = `${currentRooms} Kamar, ${currentGuests} Tamu`;
            toggleRoomGuestModal();
        }

        // Form validation and submission
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            console.log('Form submitted with method:', this.method);

            // Ensure POST method
            this.method = 'POST';

            // Basic validation
            const location = document.getElementById('location').value.trim();
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out').value;

            if (!location) {
                e.preventDefault();
                alert('Mohon masukkan lokasi atau nama hotel');
                return false;
            }

            if (!checkIn) {
                e.preventDefault();
                alert('Mohon pilih tanggal check-in');
                return false;
            }

            if (!checkOut) {
                e.preventDefault();
                alert('Mohon pilih tanggal check-out');
                return false;
            }

            const checkInDate = new Date(checkIn);
            const checkOutDate = new Date(checkOut);
            const minCheckOut = new Date(checkInDate);
            minCheckOut.setDate(minCheckOut.getDate() + 1);

            if (checkOutDate < minCheckOut) {
                e.preventDefault();
                alert('Tanggal check-out harus minimal 1 hari setelah tanggal check-in');
                return false;
            }

            console.log('Form validation passed, submitting...');
        });
    </script>

    <style>
        @keyframes fade-in-down {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fade-in {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fade-in-down {
            animation: fade-in-down 1s ease-out;
        }

        .animate-fade-in-up {
            animation: fade-in-up 1s ease-out 0.3s both;
        }

        .animate-fade-in {
            animation: fade-in 1s ease-out 0.6s both;
        }
    </style>

    {{-- Stats Section --}}
    <section class="bg-emerald-600 text-white py-16">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold mb-2">{{ $stats['total_hotels'] }}+</div>
                    <div class="text-emerald-100">Hotel Tersedia</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">{{ $stats['total_customers'] }}+</div>
                    <div class="text-emerald-100">Pelanggan Puas</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">{{ $stats['total_kota'] }}+</div>
                    <div class="text-emerald-100">Kota</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">{{ $stats['total_kamars'] }}+</div>
                    <div class="text-emerald-100">Kamar Tersedia</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Hotel Populer --}}
    <section class="max-w-6xl mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Hotel Populer</h2>
            <p class="text-gray-600 text-lg">Pilihan hotel terbaik dengan fasilitas terlengkap</p>
        </div>

        @if ($hotels->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($hotels as $hotel)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="relative">
                            <img src="{{ $hotel->gambar_url }}" alt="{{ $hotel->nama_hotel }}"
                                class="w-full h-48 object-cover">
                            <div
                                class="absolute top-4 right-4 bg-emerald-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $hotel->bintang }}★
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $hotel->nama_hotel }}</h3>
                            <p class="text-gray-600 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                {{ $hotel->kota }}
                            </p>
                            <p class="text-gray-600 mb-4">{{ Str::limit($hotel->deskripsi, 100) }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-emerald-600 font-semibold">{{ $hotel->kamar_tersedia_count }} kamar
                                    tersedia</span>
                                <a href="{{ route('hotel.show', $hotel->id_hotel) }}"
                                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('all-hotels') }}"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-lg font-semibold text-lg transition">
                    Lihat Semua Hotel
                </a>
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-600 text-lg">Belum ada hotel yang tersedia saat ini.</p>
            </div>
        @endif
    </section>

    {{-- Tentang Kami --}}
    <section id="tentang" class="max-w-6xl mx-auto px-6 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl font-bold text-gray-800 mb-6">Tentang HotelEase</h2>
                <p class="text-gray-600 leading-relaxed mb-4 text-lg">
                    HotelEase adalah platform booking hotel terpercaya yang menawarkan pengalaman menginap terbaik di
                    berbagai kota.
                </p>
                <p class="text-gray-600 leading-relaxed mb-6 text-lg">
                    Dengan fasilitas modern, lokasi strategis, dan pelayanan ramah, kami berkomitmen membuat setiap
                    perjalanan Anda berkesan dan nyaman.
                </p>
                <div class="flex flex-col gap-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-emerald-600 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Harga Terbaik</h4>
                            <p class="text-gray-600">Dapatkan penawaran harga terbaik untuk setiap booking</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-emerald-600 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Booking Mudah</h4>
                            <p class="text-gray-600">Proses booking cepat dan aman dalam hitungan menit</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-emerald-600 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Support 24/7</h4>
                            <p class="text-gray-600">Tim customer service siap membantu kapan saja</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <img src="{{ asset('storage/images/444bb2a7bf37d82c76a26fa004acaf02.jpg') }}" alt="About HotelEase"
                    class="rounded-2xl shadow-2xl">
                <div class="absolute -bottom-6 -right-6 bg-emerald-600 text-white p-6 rounded-xl shadow-xl">
                    <div class="text-3xl font-bold">10+</div>
                    <div class="text-sm">Tahun Pengalaman</div>
                </div>
            </div>
        </div>
    </section>


    {{-- CTA Section --}}
    <section class="bg-gradient-to-r from-emerald-600 to-emerald-800 text-white py-20">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold mb-4">Siap Memesan Hotel Impian Anda?</h2>
            <p class="text-xl mb-8 text-emerald-100">
                Daftar sekarang dan dapatkan diskon spesial untuk booking pertama Anda!
            </p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="{{ route('register') }}"
                    class="bg-white text-emerald-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition transform hover:scale-105 shadow-lg">
                    Daftar Sekarang
                </a>
                <a href="{{ route('login') }}"
                    class="bg-emerald-500 hover:bg-emerald-400 text-white px-8 py-4 rounded-lg font-semibold text-lg transition border-2 border-white">
                    Sudah Punya Akun? Login
                </a>
            </div>
        </div>
    </section>

    <style>
        @keyframes fade-in-down {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fade-in {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fade-in-down {
            animation: fade-in-down 1s ease-out;
        }

        .animate-fade-in-up {
            animation: fade-in-up 1s ease-out 0.3s both;
        }

        .animate-fade-in {
            animation: fade-in 1s ease-out 0.6s both;
        }
    </style>
@endsection
