@extends('layouts.app')

@section('title', 'Hasil Pencarian Hotel - HotelEase')

@section('content')
    <section class="py-6 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-900 mb-2">
                            {{ $hotels->count() }} Hotel di {{ $searchData['location'] }}
                        </h1>
                        <p class="text-gray-600 text-sm">
                            {{ date('d M Y', strtotime($searchData['check_in'])) }} -
                            {{ date('d M Y', strtotime($searchData['check_out'])) }} • {{ $searchData['rooms'] }} Kamar,
                            {{ $searchData['guests'] }} Tamu
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button
                            class="px-3 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-sm">
                            <i class="fas fa-sort mr-2"></i>Urutkan
                        </button>
                        <button onclick="toggleFilter()"
                            class="px-3 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition text-sm">
                            <i class="fas fa-filter mr-2"></i>Filter
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-6">
                {{-- Filter Sidebar --}}
                <div id="filterSidebar"
                    class="lg:w-80 bg-white rounded-xl shadow-sm border border-gray-200 p-4 h-fit lg:sticky lg:top-24">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Filter</h2>
                        <button class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">
                            Bersihkan semua
                        </button>
                    </div>

                    {{-- Harga --}}
                    <div class="mb-4">
                        <h3 class="font-medium text-gray-900 mb-3">Harga per Malam (in Rp)</h3>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input type="radio" name="price" id="price-all"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500" checked>
                                <label for="price-all" class="text-gray-700 text-sm">Semua Harga</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" name="price" id="price-1"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500">
                                <label for="price-1" class="text-gray-700 text-sm">Rp 0 - Rp 120.000</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" name="price" id="price-2"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500">
                                <label for="price-2" class="text-gray-700 text-sm">Rp 120.000 - Rp 150.000</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" name="price" id="price-3"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500">
                                <label for="price-3" class="text-gray-700 text-sm">Rp 150.000 - Rp 180.000</label>
                            </div>
                        </div>
                    </div>

                    {{-- Bintang --}}
                    <div class="mb-4">
                        <h3 class="font-medium text-gray-900 mb-3">Rating Bintang</h3>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input type="checkbox" id="star-5"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500 rounded">
                                <label for="star-5" class="text-gray-700 text-sm">
                                    <div class="flex items-center gap-1">
                                        @for ($i = 0; $i < 5; $i++)
                                            <i class="fas fa-star text-yellow-400 text-xs"></i>
                                        @endfor
                                        <span class="ml-1">5 bintang</span>
                                    </div>
                                </label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="star-4"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500 rounded">
                                <label for="star-4" class="text-gray-700 text-sm">
                                    <div class="flex items-center gap-1">
                                        @for ($i = 0; $i < 4; $i++)
                                            <i class="fas fa-star text-yellow-400 text-xs"></i>
                                        @endfor
                                        <i class="far fa-star text-yellow-400 text-xs"></i>
                                        <span class="ml-1">4 bintang</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Fasilitas --}}
                    <div class="mb-4">
                        <h3 class="font-medium text-gray-900 mb-3">Fasilitas</h3>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input type="checkbox" id="wifi"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500 rounded">
                                <label for="wifi" class="text-gray-700 text-sm">WiFi Gratis</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="parking"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500 rounded">
                                <label for="parking" class="text-gray-700 text-sm">Parkir Gratis</label>
                            </div>
                        </div>
                    </div>

                    <button
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg font-medium transition text-sm">
                        Terapkan Filter
                    </button>
                </div>

                {{-- Hotel Results --}}
                <div class="flex-1">
                    @if ($hotels->count() > 0)
                        <div class="space-y-4">
                            @foreach ($hotels as $hotel)
                                <div
                                    class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
                                    <div class="flex flex-col md:flex-row">
                                        {{-- Hotel Image --}}
                                        <div class="md:w-48 lg:w-56 flex-shrink-0">
                                            <img src="{{ $hotel->gambar_url ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=300&h=200&fit=crop' }}"
                                                alt="{{ $hotel->nama_hotel }}" class="w-full h-40 md:h-full object-cover">
                                        </div>

                                        {{-- Hotel Info --}}
                                        <div class="flex-1 p-4">
                                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-3">
                                                <div class="flex-1">
                                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                                        {{ $hotel->nama_hotel }}</h3>
                                                    <div class="flex items-center gap-2 text-gray-600 mb-2 text-sm">
                                                        <i class="fas fa-map-marker-alt text-emerald-600"></i>
                                                        <span>{{ $hotel->alamat }}, {{ $hotel->kota }}</span>
                                                    </div>

                                                    {{-- Rating --}}
                                                    <div class="flex items-center gap-3 mb-3">
                                                        <div class="flex items-center gap-2">
                                                            <div
                                                                class="flex items-center gap-1 bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                                                                @for ($i = 0; $i < $hotel->bintang; $i++)
                                                                    <i class="fas fa-star text-yellow-400"></i>
                                                                @endfor
                                                                <span
                                                                    class="font-medium ml-1">{{ $hotel->bintang }}</span>
                                                            </div>
                                                            <span
                                                                class="text-gray-500 text-xs">{{ $hotel->bintang >= 4 ? 'Baik' : 'Cukup' }}</span>
                                                        </div>
                                                    </div>

                                                    {{-- Facilities --}}
                                                    <div class="flex flex-wrap gap-2 mb-3">
                                                        @if ($hotel->fasilitas)
                                                            @php
                                                                $fasilitas = is_string($hotel->fasilitas)
                                                                    ? json_decode($hotel->fasilitas, true)
                                                                    : $hotel->fasilitas;
                                                            @endphp
                                                            @if (is_array($fasilitas))
                                                                @foreach (array_slice($fasilitas, 0, 2) as $facility)
                                                                    <div
                                                                        class="flex items-center gap-1 text-xs text-gray-600">
                                                                        <i class="fas fa-check text-emerald-600"></i>
                                                                        <span>{{ $facility }}</span>
                                                                    </div>
                                                                @endforeach
                                                                @if (count($fasilitas) > 2)
                                                                    <button
                                                                        class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">
                                                                        +{{ count($fasilitas) - 2 }} lainnya
                                                                    </button>
                                                                @endif
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>

                                                {{-- Price & Action --}}
                                                <div class="lg:text-right">
                                                    <div class="mb-2">
                                                        <span class="text-xs text-gray-500">Mulai dari</span>
                                                        <div class="text-xl font-bold text-emerald-600">
                                                            @if ($hotel->kamars->count() > 0)
                                                                Rp
                                                                {{ number_format($hotel->kamars->min('harga'), 0, ',', '.') }}
                                                            @else
                                                                Rp 0
                                                            @endif
                                                        </div>
                                                        <span class="text-xs text-gray-500">per malam</span>
                                                    </div>
                                                    <div class="text-xs text-gray-600 mb-3">
                                                        {{ $hotel->kamars->count() }} kamar tersedia
                                                    </div>
                                                    <a href="{{ route('hotel.show', $hotel->id_hotel) }}?check_in={{ $searchData['check_in'] }}&check_out={{ $searchData['check_out'] }}&guests={{ $searchData['guests'] }}"
                                                        class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition text-sm">
                                                        Pilih Kamar
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-gray-400 mb-4">
                                <i class="fas fa-search text-6xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-2">Tidak ada hotel ditemukan</h3>
                            <p class="text-gray-600 mb-4">Coba ubah kriteria pencarian Anda atau pilih lokasi lain.</p>
                            <a href="{{ route('home') }}"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-medium transition">
                                Cari Lagi
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Mobile Filter Modal --}}
    <div id="mobileFilter" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="absolute right-0 top-0 h-full w-80 bg-white overflow-y-auto">
            <div class="p-4">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Filter</h2>
                    <button onclick="toggleFilter()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                {{-- Filter content --}}
                <div class="space-y-4">
                    {{-- Harga --}}
                    <div>
                        <h3 class="font-medium text-gray-900 mb-3">Harga per Malam (in Rp)</h3>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input type="radio" name="price-mobile" id="price-all-mobile"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500" checked>
                                <label for="price-all-mobile" class="text-gray-700 text-sm">Semua Harga</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" name="price-mobile" id="price-1-mobile"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500">
                                <label for="price-1-mobile" class="text-gray-700 text-sm">Rp 0 - Rp 120.000</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" name="price-mobile" id="price-2-mobile"
                                    class="mr-2 text-emerald-600 focus:ring-emerald-500">
                                <label for="price-2-mobile" class="text-gray-700 text-sm">Rp 120.000 - Rp 150.000</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="fixed bottom-0 left-0 right-0 bg-white p-4 border-t">
                    <button
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg font-medium transition text-sm">
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleFilter() {
            const filter = document.getElementById('mobileFilter');
            filter.classList.toggle('hidden');
        }

        // Close mobile filter when clicking outside
        document.getElementById('mobileFilter').addEventListener('click', function(e) {
            if (e.target === this) {
                toggleFilter();
            }
        });
    </script>
@endsection
