@extends('layouts.app')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold">📋 Kelola Pesanan</h1>
    <p class="text-gray-600 mt-1">Total: <strong>{{ $orders->count() }}</strong> pesanan</p>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold">ID</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Pelanggan</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Total</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Waktu Ambil</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($orders as $order)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-semibold">#{{ $order->id }}</td>
                <td class="px-6 py-4">
                    <div class="font-semibold">{{ $order->customer_name }}</div>
                    <div class="text-sm text-gray-500">{{ $order->phone }}</div>
                </td>
                <td class="px-6 py-4 font-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="px-6 py-4">{{ $order->pickup_time ? $order->pickup_time->format('d/m/Y H:i') : '-' }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold text-white
                        @if($order->status == 'pending') bg-yellow-500
                        @elseif($order->status == 'confirmed') bg-blue-500
                        @elseif($order->status == 'done') bg-green-500
                        @elseif($order->status == 'cancelled') bg-red-500
                        @else bg-gray-500 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <form action="{{ url('/dashboard/orders/' . $order->id . '/status') }}" method="POST" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="px-3 py-1 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>Done</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-1 rounded-lg hover:bg-blue-600 text-sm transition">
                            Update
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl block mb-2"></i>
                    Belum ada pesanan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 flex justify-between items-center">
    <p class="text-sm text-gray-500">
        Menampilkan {{ $orders->count() }} pesanan
    </p>
    <a href="{{ url('/dashboard') }}" class="text-blue-500 hover:text-blue-700 text-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
@endsection