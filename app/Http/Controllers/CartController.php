<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class CartController extends Controller
{
    // 1. TAMBAH / UPDATE KERANJANG (AJAX)
    public function updateCart(Request $request)
    {
        $id = $request->id;
        $action = $request->action; // 'plus' or 'minus'
        
        $cart = session()->get('cart', []);
        $product = Product::find($id);

        if($action == 'plus') {
            if(isset($cart[$id])) {
                $cart[$id]['quantity']++;
            } else {
                $cart[$id] = [
                    "name" => $product->name,
                    "quantity" => 1,
                    "price" => $product->price,
                    "image" => $product->image,
                    "tenant_id" => $product->tenant_id 
                ];
            }
        } else if ($action == 'minus') {
            if(isset($cart[$id])) {
                $cart[$id]['quantity']--;
                if($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]); // Hapus jika 0
                }
            }
        }

        session()->put('cart', $cart);
        
        // Hitung total buat respon balik ke JS
        $totalQty = 0;
        $totalPrice = 0;
        foreach($cart as $item) {
            $totalQty += $item['quantity'];
            $totalPrice += $item['quantity'] * $item['price'];
        }

        return response()->json([
            'status' => 'success', 
            'cart' => $cart, 
            'totalQty' => $totalQty, 
            'totalPrice' => $totalPrice
        ]);
    }

    // 2. CHECKOUT & MIDTRANS
    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        if(!$cart) return redirect()->back()->with('error', 'Keranjang kosong');

        // Setup Midtrans (Ambil dari .env)
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false; // Ubah ke true jika sudah live
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // 1. Hitung Total Harga
        $totalPrice = 0;
        foreach($cart as $item) { $totalPrice += $item['quantity'] * $item['price']; }
        
        $firstItem = reset($cart); 

        // 2. Simpan Order ke Database
        $order = Order::create([
            // --- UPDATE: ID SIMPEL 4 DIGIT ---
            'order_code' => 'ORD-' . rand(1000, 9999), 
            'user_id' => Auth::id(),
            'tenant_id' => $firstItem['tenant_id'],
            'customer_name' => $request->customer_name,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // 3. Simpan Item Detail
        foreach($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
                'subtotal' => $details['quantity'] * $details['price']
            ]);
        }

        // 4. Request Snap Token ke Midtrans
        $params = [
            'transaction_details' => [
                // Kita pakai ID Unik (Order ID + Waktu) biar Midtrans gak nolak kalau ada order ID sama
                'order_id' => $order->id . '-' . time(), 
                'gross_amount' => $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $request->customer_name,
                'email' => Auth::user()->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);
        
        // Simpan token ke database buat referensi nanti
        $order->update(['snap_token' => $snapToken]);
        
        // 5. Kosongkan keranjang setelah order dibuat
        session()->forget('cart');

        // 6. Redirect ke Halaman Pembayaran
        return view('customer.payment', compact('order', 'snapToken'));
    }

    // 3. CALLBACK SUKSES BAYAR (Dipanggil dari Midtrans)
    public function paymentSuccess($id)
    {
        $order = Order::findOrFail($id);
        
        // Pastikan order milik user yang login (Security)
        if($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Update status jadi 'paid' (Sudah Dibayar)
        // Atau langsung 'process' jika ingin langsung masuk dapur
        $order->update(['status' => 'paid']);

        return redirect()->route('customer.history')->with('success', 'Pembayaran Berhasil! Pesanan diteruskan ke penjual.');
    }

    // 4. HALAMAN PEMBAYARAN ULANG (Diakses dari History)
    public function showPayment(\App\Models\Order $order)
    {
        // Security: Pastikan yang akses adalah pemilik order
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Kalau sudah lunas, lempar balik ke history
        if ($order->status != 'pending') {
            return redirect()->route('customer.history');
        }

        // Tampilkan halaman payment yang sama
        return view('customer.payment', [
            'order' => $order,
            'snapToken' => $order->snap_token
        ]);
    }
}