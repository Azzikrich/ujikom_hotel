@extends('layouts.app')

@section('content')
<section class="py-12 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-emerald-600">Home</a>
            <span>/</span>
            <a href="{{ route('hotels.index') }}" class="hover:text-emerald-600">Hotel</a>
            <span>/</span>
            <span class="text-gray-800">{{ $hotel->nama_hotel }}</span>
        </div>

        {{-- Hotel Info --}}
        <div class="grid lg:grid-cols-3 gap-8 mb-12">
            {{-- Main Image & Gallery --}}
            <div class="lg:col-span-2">
                <div class="bg-gray-200 rounded-2xl overflow-hidden mb-4">
                    <img src="{{ $hotel->gambar_url ?? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&h=400&fit=crop' }}" 
                         alt="{{ $hotel->nama_hotel }}" 
                         class="w-full h-96 object-cover">
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-gray-200 rounded-lg h-24">
                        <img src="{{ $hotel->gambar_url ?? 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=300&h=200&fit=crop' }}" alt="Gallery 1" class="w-full h-full object-cover rounded-lg">
                    </div>
                    <div class="bg-gray-200 rounded-lg h-24">
                        <img src="{{ $hotel->gambar_url ?? 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=300&h=200&fit=crop' }}" alt="Gallery 2" class="w-full h-full object-cover rounded-lg">
                    </div>
                    <div class="bg-gray-200 rounded-lg h-24">
                        <img src="{{ $hotel->gambar_url ?? 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=300&h=200&fit=crop' }}" alt="Gallery 3" class="w-full h-full object-cover rounded-lg">
                    </div>
                </div>
            </div>
            {{-- Hotel Details --}}
            <div class="space-y-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $hotel->nama_hotel }}</h1>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="flex items-center gap-1">
                            @for($i = 0; $i < $hotel->bintang; $i++)
                            <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                            @endfor
                            @for($i = $hotel->bintang; $i < 5; $i++)
                            <svg class="w-5 h-5 text-gray-300 fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                            @endfor
                            <span class="text-gray-600 ml-2">{{ $hotel->bintang }} bintang</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600 mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $hotel->alamat }}, {{ $hotel->kota }}</span>
                    </div>
                </div>

                <div class="border-t border-b border-gray-200 py-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Fasilitas Hotel</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        @if($hotel->fasilitas)
                            @php
                                $fasilitas = is_string($hotel->fasilitas) ? json_decode($hotel->fasilitas, true) : $hotel->fasilitas;
                            @endphp
                            @if(is_array($fasilitas))
                                @foreach($fasilitas as $facility)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>{{ $facility }}</span>
                                    </div>
                                @endforeach
                            @endif
                        @else
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Free WiFi</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Parkir Gratis</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">Deskripsi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $hotel->deskripsi ?? $hotel->nama_hotel . ' menawarkan pengalaman menginap yang tak terlupakan dengan sentuhan kemewahan dan pelayanan terbaik. Terletak di ' . $hotel->kota . ', hotel ini memberikan akses mudah ke berbagai pusat bisnis dan hiburan. Setiap kamar didesain dengan elegan dan dilengkapi fasilitas modern untuk kenyamanan tamu.' }}
                    </p>
                </div>

                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-emerald-600 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-emerald-800">Best Price Guarantee</h4>
                            <p class="text-emerald-700 text-sm">Kami menjamin harga terbaik untuk pengalaman menginap Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tipe Kamar --}}
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-8">Pilihan Tipe Kamar</h2>
            @if($tipeKamar->count() > 0)
                <div class="space-y-6">
                    @foreach($tipeKamar as $tipe => $kamars)
                        @php
                            $firstKamar = $kamars->first();
                            $availableCount = $kamars->where('status', 'tersedia')->count();
                        @endphp
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition">
                            <div class="grid md:grid-cols-3 gap-6">
                                {{-- Kamar Image --}}
                                <div class="md:col-span-1">
                                    <div class="bg-gray-200 rounded-xl h-48 md:h-full">
                                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=300&fit=crop" 
                                             alt="{{ $tipe }}" 
                                             class="w-full h-full object-cover rounded-xl">
                                    </div>
                                </div>
                                {{-- Kamar Details --}}
                                <div class="md:col-span-2">
                                    <div class="flex items-start justify-between mb-2">
                                        <h3 class="text-xl font-bold text-gray-800">{{ $tipe }}</h3>
                                        @if($availableCount > 0)
                                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Tersedia</span>
                                        @else
                                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Penuh</span>
                                        @endif
                                    </div>
                                    <p class="text-gray-600 mb-4">
                                        {{ $firstKamar->deskripsi ?? 'Kamar ' . $tipe . ' dengan fasilitas lengkap dan kenyamanan terbaik untuk pengalaman menginap yang tak terlupakan.' }}
                                    </p>
                                    
                                    <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                                        @if($firstKamar->fasilitas)
                                            @php
                                                $fasilitas = is_string($firstKamar->fasilitas) ? json_decode($firstKamar->fasilitas, true) : $firstKamar->fasilitas;
                                            @endphp
                                            @if(is_array($fasilitas))
                                                @foreach(array_slice($fasilitas, 0, 4) as $facility)
                                                    <div class="flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                                        </svg>
                                                        <span>{{ $facility }}</span>
                                                    </div>
                                                @endforeach
                                            @endif
                                        @else
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                                </svg>
                                                <span>AC</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                </svg>
                                                <span>TV LED</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                <span>Kamar Mandi</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                                </svg>
                                                <span>{{ $firstKamar->tipe_bed ?? 'King Bed' }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <div>
                                            <span class="text-gray-500 text-sm">Mulai dari</span>
                                            <div class="text-2xl font-bold text-emerald-600">
                                                Rp {{ number_format($firstKamar->harga, 0, ',', '.') }}
                                            </div>
                                            <span class="text-gray-500 text-sm">per malam</span>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm text-gray-600 mb-3">
                                                Tersedia: {{ $availableCount }} kamar
                                            </div>
                                            @if($availableCount > 0)
                                                @auth
                                                    <a href="{{ route('reservasi.create', $firstKamar->id_kamar) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-semibold transition transform hover:scale-105">
                                                        Pilih Kamar
                                                    </a>
                                                @else
                                                    <a href="{{ route('login') }}?intended={{ route('reservasi.create', $firstKamar->id_kamar) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-semibold transition transform hover:scale-105">
                                                        Login untuk Pesan
                                                    </a>
                                                @endauth
                                            @else
                                                <button disabled class="bg-gray-400 text-white px-6 py-2 rounded-lg font-semibold cursor-not-allowed">
                                                    Tidak Tersedia
                                                </button>
                                            @endif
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
                        <i class="fas fa-bed text-6xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Tidak ada kamar tersedia</h3>
                    <p class="text-gray-600">Maaf, saat ini tidak ada kamar yang tersedia di hotel ini.</p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection