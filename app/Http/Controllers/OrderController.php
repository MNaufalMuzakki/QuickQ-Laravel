<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Product;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // 2. Ambil Data Produk (untuk tau harganya)
        $product = Product::findOrFail($request->product_id);

        // 3. Hitung Total Harga
        $totalPrice = $product->price * $request->quantity;

        // 4. Simpan ke Database
        Order::create([
            'user_id' => Auth::id(),        // ID Customer yang login
            'tenant_id' => $product->tenant_id, // ID Tenant pemilik menu
            'product_id' => $product->id,   // ID Menu
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'pending',          // Status awal
        ]);

        // 5. Balik ke halaman toko dengan pesan sukses
        return back()->with('success', 'Pesanan berhasil dibuat! Mohon tunggu konfirmasi penjual.');
    }
}