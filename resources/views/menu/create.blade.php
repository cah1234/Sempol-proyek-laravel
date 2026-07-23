@extends('layouts.app')

@section('title', 'Tambah Menu')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <h1 class="text-2xl font-bold mb-6">Tambah Menu Baru</h1>
    
    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
    <form action="{{ url('/dashboard/menu') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Nama Menu <span class="text-red-500">*</span></label>
            <input type="text" name="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 @error('name') border-red-500 @enderror" 
                   value="{{ old('name') }}" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Kategori <span class="text-red-500">*</span></label>
            <select name="category" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 @error('category') border-red-500 @enderror" required>
                <option value="">Pilih Kategori</option>
                <option value="sempel" {{ old('category') == 'sempel' ? 'selected' : '' }}>Sempel</option>
                <option value="telor_gulung" {{ old('category') == 'telor_gulung' ? 'selected' : '' }}>Telor Gulung</option>
                <option value="bakso" {{ old('category') == 'bakso' ? 'selected' : '' }}>Bakso</option>
                <option value="pentol" {{ old('category') == 'pentol' ? 'selected' : '' }}>Pentol</option>
            </select>
            @error('category')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Harga (Rp) <span class="text-red-500">*</span></label>
            <input type="number" name="price" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 @error('price') border-red-500 @enderror" 
                   value="{{ old('price') }}" min="0" required>
            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Gambar</label>
            <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 @error('image') border-red-500 @enderror">
            <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG. Maks: 2MB</p>
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- ===== PERBAIKI: Checkbox Tersedia ===== -->
        <div class="mb-6">
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_available" value="1" checked class="form-checkbox text-red-600 w-5 h-5">
                <span class="ml-2 text-gray-700 font-semibold">Tersedia</span>
            </label>
            <p class="text-sm text-gray-500 mt-1">Centang jika menu tersedia untuk dipesan</p>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ url('/dashboard/menu') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                Batal
            </a>
            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection