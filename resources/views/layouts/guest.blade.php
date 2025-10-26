<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Login' }} - HotelEase</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    
    <div class="min-h-screen flex">
        {{-- Left Side - Form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white relative z-10">
            <div class="w-full max-w-md">
                {{-- Logo --}}
                <a href="/" class="flex items-center justify-center gap-3 mb-8 group">
                    <div class="bg-emerald-600 p-3 rounded-xl group-hover:bg-emerald-700 transition shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-gray-800 group-hover:text-emerald-600 transition">HotelEase</span>
                </a>

                {{-- Content (Login/Register Form) --}}
                {{ $slot }}
            </div>
        </div>

        {{-- Right Side - Background Image --}}
        <div class="hidden lg:block lg:w-1/2 relative">
            {{-- Background Image --}}
            <img src="{{ asset('storage/images/444bb2a7bf37d82c76a26fa004acaf02.jpg') }}" 
                 alt="Hotel Background" 
                 class="absolute inset-0 w-full h-full object-cover">
            
            {{-- Overlay --}}
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-600/90 to-emerald-900/90"></div>
            
            {{-- Content Overlay --}}
            <div class="relative h-full flex flex-col justify-center items-center text-white p-12 text-center">
                <div class="max-w-lg">
                    <h2 class="text-4xl font-bold mb-4">Selamat Datang di HotelEase</h2>
                    <p class="text-xl text-emerald-100 mb-8">
                        Platform booking hotel terpercaya dengan ribuan pilihan hotel di seluruh Indonesia
                    </p>
                    
                    {{-- Features --}}
                    <div class="space-y-4 text-left">
                        <div class="flex items-start gap-3">
                            <div class="bg-white/20 backdrop-blur-sm p-2 rounded-lg flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">Harga Terbaik</h3>
                                <p class="text-emerald-100">Dapatkan penawaran terbaik untuk setiap booking</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-3">
                            <div class="bg-white/20 backdrop-blur-sm p-2 rounded-lg flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">Aman & Terpercaya</h3>
                                <p class="text-emerald-100">Transaksi dijamin aman dengan enkripsi terbaik</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-3">
                            <div class="bg-white/20 backdrop-blur-sm p-2 rounded-lg flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">Support 24/7</h3>
                                <p class="text-emerald-100">Customer service siap membantu kapan saja</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>