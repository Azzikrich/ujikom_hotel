@extends('admin.layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Edit Hotel</h2>
    <p class="text-gray-600 mt-1">Perbarui informasi hotel {{ $hotel->nama_hotel }}</p>
</div>

<form action="{{ route('admin.hotel.update', $hotel->id_hotel) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Nama Hotel --}}
    <div>
        <label for="nama_hotel" class="block text-sm font-medium text-gray-700 mb-2">
            Nama Hotel <span class="text-red-500">*</span>
        </label>
        <input type="text" 
               name="nama_hotel" 
               id="nama_hotel" 
               value="{{ old('nama_hotel', $hotel->nama_hotel) }}"
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('nama_hotel') border-red-500 @enderror"
               required>
        @error('nama_hotel')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kota --}}
    <div>
        <label for="kota" class="block text-sm font-medium text-gray-700 mb-2">
            Kota <span class="text-red-500">*</span>
        </label>
        <input type="text" 
               name="kota" 
               id="kota" 
               value="{{ old('kota', $hotel->kota) }}"
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('kota') border-red-500 @enderror"
               placeholder="Contoh: Jakarta, Bandung, Bali"
               required>
        @error('kota')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Bintang --}}
    <div>
        <label for="bintang" class="block text-sm font-medium text-gray-700 mb-2">
            Kelas Hotel (Bintang) <span class="text-red-500">*</span>
        </label>
        <select name="bintang" 
                id="bintang" 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('bintang') border-red-500 @enderror"
                required>
            <option value="">-- Pilih Bintang --</option>
            @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ old('bintang', $hotel->bintang) == $i ? 'selected' : '' }}>
                    {{ $i }} ⭐
                </option>
            @endfor
        </select>
        @error('bintang')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Alamat --}}
    <div>
        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
            Alamat Lengkap <span class="text-red-500">*</span>
        </label>
        <textarea name="alamat" 
                  id="alamat" 
                  rows="3"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('alamat') border-red-500 @enderror"
                  required>{{ old('alamat', $hotel->alamat) }}</textarea>
        @error('alamat')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div>
        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
            Deskripsi Hotel
        </label>
        <textarea name="deskripsi" 
                  id="deskripsi" 
                  rows="4"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $hotel->deskripsi) }}</textarea>
        @error('deskripsi')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Upload Gambar --}}
    <div>
        <label for="gambar_hotel" class="block text-sm font-medium text-gray-700 mb-2">
            Gambar Hotel
        </label>
        
        {{-- Preview Gambar Lama --}}
        @if($hotel->gambar_hotel)
        <div class="mb-3">
            <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
            <img src="{{ $hotel->gambar_url }}" 
                 alt="{{ $hotel->nama_hotel }}" 
                 class="w-48 h-32 object-cover rounded-lg border"
                 id="current-image">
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
                       name="gambar_hotel" 
                       id="gambar_hotel" 
                       class="hidden" 
                       accept="image/*"
                       onchange="previewImage(event)">
            </label>
        </div>
        <div id="preview-container" class="mt-4 hidden">
            <p class="text-sm text-gray-600 mb-2">Preview gambar baru:</p>
            <img id="preview-image" src="" alt="Preview" class="w-48 h-32 object-cover rounded-lg border">
        </div>
        @error('gambar_hotel')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex items-center gap-3 pt-4">
        <button type="submit" 
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg font-medium transition">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.hotel.index') }}" 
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