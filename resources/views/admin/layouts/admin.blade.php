<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - HotelEase</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

    {{-- Navbar --}}
    <nav class="bg-blue-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                {{-- Brand --}}
                <div class="flex items-center">
                    <h1 class="text-xl font-bold">HotelEase Admin</h1>
                </div>

                {{-- Navigation Links --}}
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('admin.hotel.index') }}" 
                       class="hover:bg-emerald-600 px-3 py-2 rounded transition">
                        Kelola Hotel
                    </a>
                    <a href="{{ route('admin.kamar.index') }}" 
                       class="hover:bg-emerald-600 px-3 py-2 rounded transition">
                        Kelola Kamar
                    </a>
                    <a href="#" class="hover:bg-emerald-600 px-3 py-2 rounded transition">
                        Kelola Resepsionis
                    </a>
                    
                    {{-- User Dropdown --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" 
                                class="flex items-center gap-2 hover:bg-blue-600 px-3 py-2 rounded transition">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div x-show="open" 
                             @click.away="open = false"
                             x-cloak
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('profile.edit') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Edit Profil
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Mobile Menu Button --}}
                <div class="md:hidden">
                    <div x-data="{ open: false }">
                        <button @click="open = !open" class="p-2 rounded hover:bg-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <div x-show="open" 
                             @click.away="open = false"
                             x-cloak
                             class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg py-2 z-50">
                            <a href="{{ route('admin.hotel.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kelola Hotel</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kelola Kamar</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kelola Resepsionis</a>
                            <hr class="my-2">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit Profil</a>
                            <form action="{{ route('logout') }}" method="POST" class="px-4 py-2">
                                @csrf
                                <button type="submit" class="w-full text-left text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="text-center py-6 mt-10 text-gray-500 text-sm border-t">
        &copy; {{ date('Y') }} HotelEase Admin Panel. All Rights Reserved.
    </footer>

    <style>
        [x-cloak] { display: none !important; }
    </style>

</body>
</html>