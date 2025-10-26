@extends('admin.layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Edit Kamar</h2>
    <p class="text-gray-600 mt-1">Perbarui informasi kamar {{ $kamar->nomor_kamar }}</p>
</div>

<form action="{{ route('admin.kamar.update', $kamar->id_kamar) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Pilih Hotel --}}
        <div>
            <label for="id_hotel" class="block text-sm font-medium text-gray-700 mb-2">
                Hotel <span class="text-red-500">*</span>
            </label>
            <select name="id_hotel" 
                    id="id_hotel"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('id_hotel') border-red-500 @enderror"
                    required>
                <option value="">-- Pilih Hotel --</option>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id_hotel }}" {{ old('id_hotel', $kamar->id_hotel) == $hotel->id_hotel ? 'selected' : '' }}>
                        {{ $hotel->nama_hotel }}
                    </option>
                @endforeach
            </select>
            @error('id_hotel')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nomor Kamar --}}
        <div>
            <label for="nomor_kamar" class="block text-sm font-medium text-gray-700 mb-2">
                Nomor Kamar <span class="text-red-500">*</span>
            </label>
            <input type="text" 
                   name="nomor_kamar" 
                   id="nomor_kamar" 
                   value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('nomor_kamar') border-red-500 @enderror"
                   required>
            @error('nomor_kamar')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Tipe Kamar --}}
        <div>
            <label for="tipe_kamar" class="block text-sm font-medium text-gray-700 mb-2">
                Tipe Kamar <span class="text-red-500">*</span>
            </label>
            <select name="tipe_kamar" 
                    id="tipe_kamar"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('tipe_kamar') border-red-500 @enderror"
                    required>
                <option value="">-- Pilih Tipe --</option>
                <option value="Standard" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Standard' ? 'selected' : '' }}>Standard</option>
                <option value="Deluxe" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                <option value="Suite" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Suite' ? 'selected' : '' }}>Suite</option>
                <option value="Presidential Suite" {{ old('tipe_kamar', $kamar->tipe_kamar) == 'Presidential Suite' ? 'selected' : '' }}>Presidential Suite</option>
            </select>
            @error('tipe_kamar')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Harga --}}
        <div>
            <label for="harga" class="block text-sm font-medium text-gray-700 mb-2">
                Harga per Malam (Rp) <span class="text-red-500">*</span>
            </label>
            <input type="number" 
                   name="harga" 
                   id="harga" 
                   value="{{ old('harga', $kamar->harga) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('harga') border-red-500 @enderror"
                   min="0"
                   step="1000"
                   required>
            @error('harga')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        {{-- Status --}}
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                Status <span class="text-red-500">*</span>
            </label>
            <select name="status" 
                    id="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    required>
                <option value="tersedia" {{ old('status', $kamar->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="dipesan" {{ old('status', $kamar->status) == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                <option value="tidak_tersedia" {{ old('status', $kamar->status) == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                <option value="maintenance" {{ old('status', $kamar->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>

        {{-- Kapasitas --}}
        <div>
            <label for="kapasitas" class="block text-sm font-medium text-gray-700 mb-2">
                Kapasitas (orang) <span class="text-red-500">*</span>
            </label>
            <input type="number" 
                   name="kapasitas" 
                   id="kapasitas" 
                   value="{{ old('kapasitas', $kamar->kapasitas) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                   min="1"
                   required>
        </div>

        {{-- Ukuran Kamar --}}
        <div>
            <label for="ukuran_kamar" class="block text-sm font-medium text-gray-700 mb-2">
                Ukuran Kamar
            </label>
            <input type="text" 
                   name="ukuran_kamar" 
                   id="ukuran_kamar" 
                   value="{{ old('ukuran_kamar', $kamar->ukuran_kamar) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                   placeholder="25 m²">
        </div>

        {{-- Tipe Bed --}}
        <div>
            <label for="tipe_bed" class="block text-sm font-medium text-gray-700 mb-2">
                Tipe Bed
            </label>
            <select name="tipe_bed" 
                    id="tipe_bed"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">-- Pilih Tipe Bed --</option>
                <option value="Single Bed" {{ old('tipe_bed', $kamar->tipe_bed) == 'Single Bed' ? 'selected' : '' }}>Single Bed</option>
                <option value="Twin Bed" {{ old('tipe_bed', $kamar->tipe_bed) == 'Twin Bed' ? 'selected' : '' }}>Twin Bed</option>
                <option value="Double Bed" {{ old('tipe_bed', $kamar->tipe_bed) == 'Double Bed' ? 'selected' : '' }}>Double Bed</option>
                <option value="Queen Bed" {{ old('tipe_bed', $kamar->tipe_bed) == 'Queen Bed' ? 'selected' : '' }}>Queen Bed</option>
                <option value="King Bed" {{ old('tipe_bed', $kamar->tipe_bed) == 'King Bed' ? 'selected' : '' }}>King Bed</option>
            </select>
        </div>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
            Deskripsi Kamar
        </label>
        <textarea name="deskripsi" 
                  id="deskripsi" 
                  rows="4"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('deskripsi', $kamar->deskripsi) }}</textarea>
    </div>

    {{-- Fasilitas --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Fasilitas Kamar
        </label>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @php
                $fasilitasList = [
                    'WiFi Gratis', 'AC', 'TV', 'Kulkas', 'Kamar Mandi Dalam', 
                    'Air Panas', 'Handuk', 'Toiletries', 'Lemari', 'Meja Kerja',
                    'Telepon', 'Safe Box', 'Balkon', 'Pemandangan',
                ];
                $selectedFasilitas = old('fasilitas', $kamar->fasilitas ?? []);
            @endphp
            @foreach($fasilitasList as $fasilitas)
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" 
                           name="fasilitas[]" 
                           value="{{ $fasilitas }}"
                           class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                           {{ in_array($fasilitas, $selectedFasilitas) ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">{{ $fasilitas }}</span>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Upload Gambar --}}
    <div>
        <label for="gambar_kamar" class="block text-sm font-medium text-gray-700 mb-2">
            Gambar Kamar
        </label>
        
        @if($kamar->gambar_kamar)
        <div class="mb-3">
            <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
            <img src="{{ $kamar->gambar_url }}" 
                 alt="Kamar {{ $kamar->nomor_kamar }}" 
                 class="w-48 h-32 object-cover rounded-lg border">
        </div>
        @endif

        <div class="flex items-center gap-4">
            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer hover:bg-gray-50">
                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <svg class="w-8 h-8 mb-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    <p class="mb-1 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload gambar baru</span></p>
                    <p class="text-xs text-gray-500">PNG, JPG, JPEG (Max. 2MB)</p>
                </div>
                <input type="file" 
                       name="gambar_kamar" 
                       id="gambar_kamar" 
                       class="hidden" 
                       accept="image/*"
                       onchange="previewImage(event)">
            </label>
        </div>
        <div id="preview-container" class="mt-4 hidden">
            <p class="text-sm text-gray-600 mb-2">Preview gambar baru:</p>
            <img id="preview-image" src="" alt="Preview" class="w-48 h-32 object-cover rounded-lg border">
        </div>
        @error('gambar_kamar')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex items-center gap-3 pt-4 border-t">
        <button type="submit" 
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-medium transition">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.kamar.index') }}" 
           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-medium transition">
            Batal
        </a>
    </div>
</form>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
            document.getElementById('preview-container').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection