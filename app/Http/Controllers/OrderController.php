<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya untuk admin.');
        }

        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'customer_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'address' => 'nullable|string',
                'pickup_method' => 'required|in:ambil,antar',
                'pickup_time' => 'required|date', // ← PASTIKAN INI
                'notes' => 'nullable|string',
                'items' => 'required|array',
                'items.*.name' => 'required|string',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.price' => 'required|numeric',
                'total_price' => 'required|numeric',
            ]);

            // Simpan ke database
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'] ?? null,
                'pickup_method' => $validated['pickup_method'],
                'items' => $validated['items'],
                'total_price' => $validated['total_price'],
                'pickup_time' => $validated['pickup_time'], // ← PASTIKAN INI
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil disimpan!',
                'order' => $order
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya untuk admin.');
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,done,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diupdate!');
    }
}