<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tenant;
use App\Models\Product;
use App\Models\Order;
use App\Models\Review;

class CustomerController extends Controller
{
    // 1. HALAMAN UTAMA (Pencarian)
    public function index(Request $request)
    {
        $query = Tenant::where('is_open', true);

        if ($request->has('search') && $request->search != null) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('products', function($subQuery) use ($search) {
                      $subQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $tenants = $query->get();
        return view('customer.index', compact('tenants'));
    }

    // 2. DETAIL TENANT
    public function show($id)
    {
        $tenant = Tenant::findOrFail($id);
        
        // UPDATE BARIS INI: Tambahkan where status available
        $products = Product::where('tenant_id', $id)
                           ->where('status', 'available') // <--- FILTER PENTING INI
                           ->get();

        return view('customer.show', compact('tenant', 'products'));
    }

    // 3. RIWAYAT PESANAN (Filter Hidden)
    public function history()
    {
        $orders = \App\Models\Order::where('user_id', \Illuminate\Support\Facades\Auth::id())
                    ->where('is_hidden_by_customer', false)
                    // TAMBAHKAN 'tenant' DISINI
                    ->with(['items.product', 'review', 'tenant']) 
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('customer.history', compact('orders'));
    }

    // 4. FORM REVIEW
    public function writeReview($orderId)
    {
        $order = Order::where('id', $orderId)->where('user_id', Auth::id())->firstOrFail();
        
        if($order->review) {
            return redirect()->route('customer.history')->with('error', 'Anda sudah mengulas pesanan ini.');
        }

        return view('customer.review', compact('order'));
    }

    // 5. SIMPAN REVIEW
    // SIMPAN REVIEW (JURUS TEMBAK LANGSUNG)
    // SIMPAN REVIEW (CARA MANUAL / NEW INSTANCE)
    public function storeReview(\Illuminate\Http\Request $request, $orderId)
    {
        // 1. Cari Order
        $order = \App\Models\Order::findOrFail($orderId);
        
        // 2. Validasi
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500'
        ]);

        // 3. SIMPAN MANUAL (Bypass $fillable)
        $review = new \App\Models\Review(); // Bikin objek baru
        
        $review->order_id  = $order->id;
        $review->user_id   = \Illuminate\Support\Facades\Auth::id();
        $review->tenant_id = $order->tenant_id;
        $review->rating    = $request->rating;
        $review->comment   = $request->comment;
        
        $review->save(); // Simpan ke database

        return redirect()->route('customer.history')->with('success', 'Terima kasih atas ulasan Anda!');
    }

    // 6. HAPUS RIWAYAT (Sembunyikan)
    public function hideHistory($orderId)
    {
        $order = Order::where('id', $orderId)->where('user_id', Auth::id())->firstOrFail();
        
        $order->update(['is_hidden_by_customer' => true]);
        
        return back()->with('success', 'Riwayat dihapus.');
    }
}