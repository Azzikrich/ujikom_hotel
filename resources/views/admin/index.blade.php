@extends('admin.layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Hotel</h2>
        <a href="{{ route('admin.hotel.create') }}"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition">
            + Tambah Hotel
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($hotels->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama
                            Hotel</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kota</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bintang
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah
                            Kamar</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($hotels as $index => $hotel)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">
                                <img src="{{ $hotel->gambar_url }}" alt="{{ $hotel->nama_hotel }}"
                                    class="w-16 h-16 object-cover rounded">
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $hotel->nama_hotel }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $hotel->kota ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-yellow-600 font-semibold">
                                ⭐ {{ $hotel->bintang ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ Str::limit($hotel->alamat, 40) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded text-xs font-medium">
                                    {{ $hotel->kamars_count }} kamar
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if ($hotel->is_verified)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-medium">✓
                                        Terverifikasi</span>
                                @else
                                    <span
                                        class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-medium">Pending</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.hotel.edit', $hotel->id_hotel) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.hotel.destroy', $hotel->id_hotel) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus hotel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                </path>
            </svg>
            <p class="mt-4 text-gray-600">Belum ada hotel yang terdaftar.</p>
            <a href="{{ route('admin.hotel.create') }}"
                class="mt-4 inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">
                Tambah Hotel Pertama
            </a>
        </div>
    @endif
@endsection
