@extends('layouts.app')

@section('title', 'Semua Hotel - HotelEase')

@section('content')
<section class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">
                        Semua Hotel Tersedia
                    </h1>
                    <p class="text-gray-600">
                        Temukan berbagai pilihan hotel terbaik di seluruh kota
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        <i class="fas fa-sort mr-2"></i>Urutkan
                    </button>
                    <button onclick="toggleFilter()" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            {{-- Filter Sidebar --}}
            <div id="filterSidebar" class="lg:w-80 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 h-fit lg:sticky lg:top-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-semibold text-gray-900">Filter</h2>
                    <button class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">
                        Bersihkan
                    </button>
                </div>

                {{-- Kota --}}
                <div class="mb-6">
                    <h3 class="font-medium text-gray-900 mb-4">Kota</h3>
                    <div class="space-y-3 max-h-60 overflow-y-auto">
                        <div class="flex items-center">
                            <input type="checkbox" id="city-all" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded" checked>
                            <label for="city-all" class="text-gray-700">Semua Kota</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="city-bandung" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded">
                            <label for="city-bandung" class="text-gray-700">Bandung</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="city-jakarta" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded">
                            <label for="city-jakarta" class="text-gray-700">Jakarta</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="city-bali" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded">
                            <label for="city-bali" class="text-gray-700">Bali</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="city-surabaya" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded">
                            <label for="city-surabaya" class="text-gray-700">Surabaya</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="city-yogyakarta" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded">
                            <label for="city-yogyakarta" class="text-gray-700">Yogyakarta</label>
                        </div>
                    </div>
                </div>

                {{-- Harga --}}
                <div class="mb-6">
                    <h3 class="font-medium text-gray-900 mb-4">Harga per Malam</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="radio" name="price" id="price-all" class="mr-3 text-emerald-600 focus:ring-emerald-500" checked>
                            <label for="price-all" class="text-gray-700">Semua Harga</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" name="price" id="price-1" class="mr-3 text-emerald-600 focus:ring-emerald-500">
                            <label for="price-1" class="text-gray-700">Rp 0 - Rp 200.000</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" name="price" id="price-2" class="mr-3 text-emerald-600 focus:ring-emerald-500">
                            <label for="price-2" class="text-gray-700">Rp 200.000 - Rp 400.000</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" name="price" id="price-3" class="mr-3 text-emerald-600 focus:ring-emerald-500">
                            <label for="price-3" class="text-gray-700">Rp 400.000+</label>
                        </div>
                    </div>
                </div>

                {{-- Bintang --}}
                <div class="mb-6">
                    <h3 class="font-medium text-gray-900 mb-4">Rating Bintang</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="checkbox" id="star-5" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded">
                            <label for="star-5" class="text-gray-700">
                                <div class="flex items-center gap-1">
                                    @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    @endfor
                                    <span class="ml-1">5 bintang</span>
                                </div>
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="star-4" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded">
                            <label for="star-4" class="text-gray-700">
                                <div class="flex items-center gap-1">
                                    @for($i = 0; $i < 4; $i++)
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    @endfor
                                    <i class="far fa-star text-yellow-400 text-sm"></i>
                                    <span class="ml-1">4 bintang</span>
                                </div>
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="star-3" class="mr-3 text-emerald-600 focus:ring-emerald-500 rounded">
                            <label for="star-3" class="text-gray-700">
                                <div class="flex items-center gap-1">
                                    @for($i = 0; $i < 3; $i++)
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    @endfor
                                    @for($i = 0; $i < 2; $i++)
                                    <i class="far fa-star text-yellow-400 text-sm"></i>
                                    @endfor
                                    <span class="ml-1">3 bintang</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-lg font-medium transition">
                    Terapkan Filter
                </button>
            </div>

            {{-- Hotel Results --}}
            <div class="flex-1">
                @if(isset($hotels) && $hotels->count() > 0)
                    @foreach($hotels as $kota => $hotelList)
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-1 h-8 bg-emerald-600 rounded-full"></div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ $kota }}</h2>
                            <span class="text-gray-500">• {{ $hotelList->count() }} hotel tersedia</span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                            @foreach($hotelList as $hotel)
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
                                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop" 
                                     alt="{{ $hotel->nama_hotel }}" 
                                     class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900 mb-2">{{ $hotel->nama_hotel }}</h3>
                                    <div class="flex items-center gap-2 text-gray-600 mb-3">
                                        <i class="fas fa-map-marker-alt text-emerald-600 text-sm"></i>
                                        <span class="text-sm">{{ $hotel->alamat }}, {{ $hotel->kota }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="flex items-center gap-1 bg-green-100 text-green-800 px-2 py-1 rounded text-sm">
                                            <i class="fas fa-star text-yellow-400"></i>
                                            <span class="font-medium">{{ $hotel->rating ?? '4.5' }}</span>
                                        </div>
                                        <span class="text-gray-500 text-sm">Baik • {{ rand(100, 5000) }} Review</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            @php
                                                $minPrice = $hotel->kamars->min('harga_per_malam') ?? 0;
                                            @endphp
                                            <div class="text-2xl font-bold text-emerald-600">Rp {{ number_format($minPrice, 0, ',', '.') }}</div>
                                            <span class="text-sm text-gray-500">per malam</span>
                                        </div>
                                        @if($hotel->id)
                                            <a href="{{ route('hotel.show', $hotel->id) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                                Lihat
                                            </a>
                                        @else
                                            <span class="bg-gray-400 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                                Tidak Tersedia
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @else
                {{-- Fallback data statis --}}
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-1 h-8 bg-emerald-600 rounded-full"></div>
                        <h2 class="text-2xl font-bold text-gray-900">Demo Hotels</h2>
                        <span class="text-gray-500">• 3 hotel tersedia</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop" 
                                 alt="Hotel Demo 1" 
                                 class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 mb-2">Hotel Demo 1</h3>
                                <div class="flex items-center gap-2 text-gray-600 mb-3">
                                    <i class="fas fa-map-marker-alt text-emerald-600 text-sm"></i>
                                    <span class="text-sm">Jakarta</span>
                                </div>
                                <div class="flex items-center gap-2 mb-3">
                                    <div class="flex items-center gap-1 bg-green-100 text-green-800 px-2 py-1 rounded text-sm">
                                        <i class="fas fa-star text-yellow-400"></i>
                                        <span class="font-medium">4.5</span>
                                    </div>
                                    <span class="text-gray-500 text-sm">Baik • 1000 Review</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-2xl font-bold text-emerald-600">Rp 300.000</div>
                                        <span class="text-sm text-gray-500">per malam</span>
                                    </div>
                                    <a href="{{ route('hotel.show', 1) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                        Lihat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-yellow-800">Data hotel belum tersedia di database. Silakan tambahkan hotel melalui panel admin.</p>
                    </div>
                </div>
                @endif


                {{-- Load More --}}
                <div class="text-center mt-8">
                    <button class="bg-white hover:bg-gray-50 text-emerald-600 border border-emerald-600 px-8 py-3 rounded-lg font-medium transition">
                        Muat Lebih Banyak Hotel
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFilter() {
    // Filter functionality here
    alert('Filter functionality akan datang!');
}
</script>
@endsection