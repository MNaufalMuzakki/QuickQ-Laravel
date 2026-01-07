<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // Wajib import DB
use App\Models\Product; 
use App\Models\Order;

class TenantController extends Controller
{
    // 1. DASHBOARD
   public function dashboard()
    {
        $tenant = Auth::user()->tenant;
        $products = Product::where('tenant_id', $tenant->id)->get();
        
        // Ambil data pesanan (seperti sebelumnya)
        $orders = Order::where('tenant_id', $tenant->id)
                        ->where('status', '!=', 'pending')
                        ->where('is_hidden_by_tenant', false)
                        ->with(['items', 'review.user'])
                        ->orderBy('created_at', 'asc')
                        ->get();

        // --- BAGIAN BARU: HITUNG PENDAPATAN ---
        // Kita hitung total harga dari pesanan yang statusnya sudah 'done'
        $revenue = Order::where('tenant_id', $tenant->id)
                        ->where('status', 'done') 
                        ->sum('total_price');

        // Jangan lupa kirim variabel '$revenue' ke view
        return view('tenant.dashboard', compact('tenant', 'products', 'orders', 'revenue'));
    }

    // --- MANAJEMEN PRODUK (CRUD) ---

    public function createProduct()
    {
        return view('tenant.create_product');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|max:2048',
        ]);

        $tenant = Auth::user()->tenant;
        $path = $request->file('image')->store('products', 'public');

        Product::create([
            'tenant_id' => $tenant->id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $path,
            'status' => 'available'
        ]);

        return redirect()->route('tenant.dashboard')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        if ($product->tenant_id !== Auth::user()->tenant->id) abort(403);
        return view('tenant.edit_product', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        if ($product->tenant_id !== Auth::user()->tenant->id) abort(403);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
        ];

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('tenant.dashboard')->with('success', 'Menu berhasil diperbarui!');
    }

    // 5. DELETE (Hapus Menu dengan Proteksi)
    // GANTI FUNCTION INI
    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);

        if ($product->tenant_id !== Auth::user()->tenant->id) {
            abort(403);
        }

        // 1. CEK: Apakah menu ini pernah dipesan orang?
        // Kita cek di tabel order_items
        $hasHistory = \App\Models\OrderItem::where('product_id', $id)->exists();

        if ($hasHistory) {
            // JIKA ADA RIWAYAT: Jangan dihapus, tapi ubah status jadi 'unavailable'
            $product->update(['status' => 'unavailable']);
            
            return redirect()->route('tenant.dashboard')
                ->with('success', 'Menu ini memiliki riwayat transaksi. Menu tidak dihapus, hanya disembunyikan dari pembeli.');
        }

        // 2. JIKA BELUM PERNAH DIPESAN: Hapus permanen
        try {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->delete();

            return redirect()->route('tenant.dashboard')->with('success', 'Menu berhasil dihapus permanen!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    // --- MANAJEMEN PROFIL ---

    public function editProfile()
    {
        $tenant = Auth::user()->tenant;
        return view('tenant.edit_profile', compact('tenant'));
    }

    public function updateProfile(Request $request)
    {
        $tenant = Auth::user()->tenant;
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = ['name' => $request->name, 'description' => $request->description];

        if ($request->hasFile('image')) {
            if ($tenant->image) Storage::disk('public')->delete($tenant->image);
            $data['image'] = $request->file('image')->store('tenants', 'public');
        }

        $tenant->update($data);
        return redirect()->route('tenant.dashboard')->with('success', 'Profil toko diperbarui!');
    }

    // --- MANAJEMEN ORDER (STATUS & HIDE) ---

    // 1. Update Status (Pakai Query Builder biar aman dari error ENUM)
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        if ($order->tenant_id !== Auth::user()->tenant->id) abort(403);

        $request->validate(['status' => 'required|in:process,ready,done']);

        // Force update bypass model protection
        DB::table('orders')->where('id', $id)->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

        $messages = [
            'process' => 'Pesanan sedang dimasak! 🔥',
            'ready'   => 'Customer sudah dipanggil! 🔔',
            'done'    => 'Pesanan selesai. Mantap! ✅'
        ];

        return back()->with('success', $messages[$request->status] ?? 'Status diperbarui');
    }

    // 2. Hide Order Selesai
    public function hideOrder($id)
    {
        $order = Order::where('id', $id)->where('tenant_id', Auth::user()->tenant->id)->firstOrFail();
        
        if($order->status == 'done') {
            $order->update(['is_hidden_by_tenant' => true]);
            return back()->with('success', 'Pesanan dihapus dari daftar.');
        }
        
        return back()->with('error', 'Pesanan belum selesai.');
    }

    // FITUR BUKA/TUTUP TOKO
    public function toggleStatus()
    {
        $tenant = Auth::user()->tenant;
        
        // Ubah status kebalikannya (Kalau Buka jadi Tutup, Kalau Tutup jadi Buka)
        $tenant->update([
            'is_open' => ! $tenant->is_open
        ]);

        $status = $tenant->is_open ? 'BUKA' : 'TUTUP';
        return back()->with('success', "Status toko berhasil diubah menjadi: $status");
    }
}