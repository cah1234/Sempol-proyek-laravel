@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Kelola Menu</h1>
    <!-- PERBAIKI LINK INI -->
    <a href="{{ url('/dashboard/menu/create') }}" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
        <i class="fas fa-plus"></i> Tambah Menu
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left">Gambar</th>
                <th class="px-6 py-3 text-left">Nama</th>
                <th class="px-6 py-3 text-left">Kategori</th>
                <th class="px-6 py-3 text-left">Harga</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($menus as $menu)
            <tr>
                <td class="px-6 py-4">
                    @if($menu->image)
                        <img src="{{ Storage::url($menu->image) }}" class="w-16 h-16 object-cover rounded">
                    @else
                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                            <i class="fas fa-utensils text-gray-400"></i>
                        </div>
                    @endif
                </td>
                <td class="px-6 py-4 font-semibold">{{ $menu->name }}</td>
                <td class="px-6 py-4 capitalize">{{ str_replace('_', ' ', $menu->category) }}</td>
                <td class="px-6 py-4">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded text-white text-sm {{ $menu->is_available ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <!-- PERBAIKI LINK INI -->
                    <a href="{{ url('/dashboard/menu/' . $menu->id . '/edit') }}" class="text-blue-600 hover:underline mr-2">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ url('/dashboard/menu/' . $menu->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada menu</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection