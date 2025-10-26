@extends('admin.layouts.admin')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Kelola Kamar</h2>
        <p class="text-gray-600 mt-1">Kelola semua kamar di berbagai hotel</p>
    </div>
    <a href="{{ route('admin.kamar.create') }}" 
       class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition">
        + Tambah Kamar
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if($kamars->count() > 0)
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hotel</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Kamar</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Kamar</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kapasitas</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($kamars as $index => $kamar)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <img src="{{ $kamar->gambar_url }}" 
                                 alt="Kamar {{ $kamar->nomor_kamar }}" 
                                 class="w-20 h-16 object-cover rounded">
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $kamar->hotel->nama_hotel }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $kamar->nomor_kamar }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $kamar->tipe_kamar }}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-emerald-600">{{ $kamar->harga_format }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $kamar->kapasitas }} orang</td>
                        <td class="px-4 py-3 text-sm">
                            @php
                                $colors = [
                                    'tersedia' => 'bg-green-100 text-green-800',
                                    'dipesan' => 'bg-blue-100 text-blue-800',
                                    'tidak_tersedia' => 'bg-red-100 text-red-800',
                                    'maintenance' => 'bg-yellow-100 text-yellow-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $colors[$kamar->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $kamar->status_text }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.kamar.edit', $kamar->id_kamar) }}" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                    Edit
                                </a>
                                <form action="{{ route('admin.kamar.destroy', $kamar->id_kamar) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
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
    </div>
@else
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
        </svg>
        <p class="mt-4 text-gray-600">Belum ada kamar yang terdaftar.</p>
        <a href="{{ route('admin.kamar.create') }}" 
           class="mt-4 inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">
            Tambah Kamar Pertama
        </a>
    </div>
@endif
@endsection