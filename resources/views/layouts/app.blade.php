<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'HotelEase - Booking Hotel Terbaik')</title>
    <meta name="description" content="@yield('description', 'Platform booking hotel terpercaya dengan harga terbaik dan pelayanan 24/7')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-gray-50 text-gray-900 flex flex-col min-h-screen">
    {{-- Navbar --}}
    <nav id="navbar" class="fixed top-0 left-0 w-full bg-white/95 backdrop-blur-sm shadow-md z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                {{-- Brand --}}
                <div class="flex items-center">
                    <a href="/" class="flex items-center gap-2 group">
                        <div class="bg-emerald-600 p-1.5 rounded-lg group-hover:bg-emerald-700 transition">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-gray-800 group-hover:text-emerald-600 transition">HotelEase</span>
                    </a>
                </div>

                {{-- Desktop Navigation --}}
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('all-hotels') }}" 
                       class="text-gray-700 hover:text-emerald-600 font-medium px-3 py-2 rounded-lg transition {{ request()->routeIs('all-hotels') ? 'text-emerald-600 bg-emerald-50' : '' }}">
                        Semua Hotel
                    </a>
                    @auth
                    <a href="{{ route('reservasi.index') }}" 
                       class="text-gray-700 hover:text-emerald-600 font-medium px-3 py-2 rounded-lg transition {{ request()->routeIs('reservasi.index') ? 'text-emerald-600 bg-emerald-50' : '' }}">
                        Reservasi Saya
                    </a>
                    @endauth
                    <a href="/#tentang"
                       class="text-gray-700 hover:text-emerald-600 font-medium px-3 py-2 rounded-lg transition">
                        Tentang Kami
                    </a>
                    <a href="#kontak"
                       class="text-gray-700 hover:text-emerald-600 font-medium px-3 py-2 rounded-lg transition">
                        Kontak
                    </a>

                    {{-- Auth Links --}}
                    <div class="flex items-center space-x-3 ml-4 pl-4 border-l border-gray-200">
                        @auth
                            {{-- User dropdown --}}
                            <div x-data="{ open: false }" class="relative">
                                <button type="button" @click="open = !open"
                                    class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition">
                                    <div class="w-7 h-7 bg-emerald-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="text-gray-800 font-medium hidden lg:block">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4 text-gray-600 transition-transform" :class="open && 'rotate-180'"
                                        viewBox="0 0 20 20" fill="none">
                                        <path d="M5 7l5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>

                                {{-- Dropdown panel --}}
                                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                    @click.away="open = false" x-cloak
                                    class="absolute right-0 mt-2 w-48 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 py-2 z-50">
                                    <div class="px-3 py-2 border-b border-gray-100">
                                        <p class="text-xs text-gray-500">Signed in as</p>
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->email }}</p>
                                    </div>
                                    <a href="{{ url('/dashboard') }}"
                                        class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                            </path>
                                        </svg>
                                        Dashboard
                                    </a>
                                    <a href="{{ route('profile.edit') }}"
                                        class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        Profil Saya
                                    </a>
                                    <div class="border-t border-gray-100 mt-1 pt-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                class="flex items-center gap-2 w-full px-3 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                                    </path>
                                                </svg>
                                                Logout
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}"
                               class="text-gray-700 hover:text-emerald-600 font-medium px-3 py-2 rounded-lg transition">
                                Login
                            </a>
                            <a href="{{ route('register') }}"
                               class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition">
                                Daftar
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Mobile menu button --}}
                <div class="md:hidden">
                    <button @click="open = !open" type="button" x-data="{ open: false }"
                        class="p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                        <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    {{-- Mobile menu --}}
                    <div x-show="open" x-cloak @click.away="open = false"
                        class="absolute top-full left-0 right-0 bg-white border-t border-gray-200 shadow-lg">
                        <div class="px-4 py-3 space-y-1">
                            <a href="{{ route('all-hotels') }}"
                               class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition font-medium">
                                Semua Hotel
                            </a>
                            @auth
                            <a href="{{ route('reservasi.index') }}"
                               class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition font-medium">
                                Reservasi Saya
                            </a>
                            @endauth
                            <a href="/#tentang"
                               class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition font-medium">
                                Tentang Kami
                            </a>
                            <a href="#kontak"
                               class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition font-medium">
                                Kontak
                            </a>

                            @auth
                                <div class="border-t border-gray-200 pt-3 mt-3 space-y-2">
                                    <div class="px-3 py-2 bg-gray-50 rounded-lg">
                                        <p class="text-xs text-gray-500">Signed in as</p>
                                        <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                    </div>
                                    <a href="{{ url('/dashboard') }}"
                                       class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition font-medium">
                                        Dashboard
                                    </a>
                                    <a href="{{ route('profile.edit') }}"
                                       class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition font-medium">
                                        Profil
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg transition font-medium">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="border-t border-gray-200 pt-3 mt-3 space-y-2">
                                    <a href="{{ route('login') }}"
                                       class="block px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition font-medium">
                                        Login
                                    </a>
                                    <a href="{{ route('register') }}"
                                       class="block px-3 py-2 text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg text-center font-medium transition">
                                        Daftar
                                    </a>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Spacer for fixed navbar --}}
    <div class="h-16"></div>

    {{-- Main Content --}}
    <main class="flex-1 w-full">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                {{-- Brand --}}
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="bg-emerald-600 p-1.5 rounded-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                </path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">HotelEase</span>
                    </div>
                    <p class="text-gray-400 text-sm mb-4 max-w-md">
                        Platform booking hotel terpercaya dengan harga terbaik dan pelayanan 24/7.
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="w-8 h-8 bg-gray-800 hover:bg-emerald-600 rounded-full flex items-center justify-center transition">
                            <i class="fab fa-facebook-f text-xs"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-gray-800 hover:bg-emerald-600 rounded-full flex items-center justify-center transition">
                            <i class="fab fa-twitter text-xs"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-gray-800 hover:bg-emerald-600 rounded-full flex items-center justify-center transition">
                            <i class="fab fa-instagram text-xs"></i>
                        </a>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="text-white font-semibold text-sm mb-3">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('all-hotels') }}" class="hover:text-emerald-400 transition">Semua Hotel</a></li>
                        <li><a href="/#tentang" class="hover:text-emerald-400 transition">Tentang Kami</a></li>
                        <li><a href="#kontak" class="hover:text-emerald-400 transition">Kontak</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="text-white font-semibold text-sm mb-3">Hubungi Kami</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-envelope text-emerald-400 mt-0.5 text-xs"></i>
                            <span>info@hotelease.com</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-phone text-emerald-400 mt-0.5 text-xs"></i>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-map-marker-alt text-emerald-400 mt-0.5 text-xs"></i>
                            <span>Jakarta, Indonesia</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Copyright --}}
            <div class="border-t border-gray-800 mt-6 pt-6 text-center">
                <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} HotelEase. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <style>
        [x-cloak] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Navbar scroll effect */
        #navbar.scrolled {
            @apply shadow-lg bg-white;
        }
    </style>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 10) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>