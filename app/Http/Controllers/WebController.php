<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;

class WebController extends Controller
{
    public function index() {
        // Menampilkan katalog (Fitur Read)
        $products = Product::all();
        return view('home', compact('products'));
    }

    public function checkout(Request $request) {
        // 1. Setup Konfigurasi Midtrans
        
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
        
    
        // PERBAIKAN DI SINI:
        // Hapus baris CURLOPT_SSL_VERIFYHOST => 0 yang tadi
        // Cukup matikan VERIFYPEER saja.
        Config::$curlOptions = [
            CURLOPT_SSL_VERIFYPEER => false, 
            CURLOPT_SSL_VERIFYHOST => 0, // Kembalikan ke 0 untuk localhost
            CURLOPT_HTTPHEADER => []     // <--- INI KUNCINYA (Wadah header kosong)
        ];

        // 2. Simpan Order ke Database
        $product = Product::find($request->product_id);
        $totalHarga = $product->price * $request->qty;

        $order = new Order();
        $order->customer_name = $request->customer_name;
        $order->qty = $request->qty;
        $order->total_price = $totalHarga;
        $order->status = 'Unpaid';
        $order->save();

        // 3. Siapkan Parameter untuk API Midtrans
        $params = array(
            'transaction_details' => array(
                'order_id' => $order->id,
                'gross_amount' => $totalHarga,
            ),
            'customer_details' => array(
                'first_name' => $request->customer_name,
            ),
        );

        // 4. Minta Snap Token ke API
        $snapToken = Snap::getSnapToken($params);

        // 5. Simpan token ke database (opsional, tapi bagus untuk tracking)
        $order->snap_token = $snapToken;
        $order->save();

        // 6. Tampilkan halaman bayar
        return view('payment', compact('snapToken', 'order'));
    }

    // Callback handler untuk update status otomatis (Opsional untuk tahap awal)
    public function callback(Request $request) {
        $serverKey = config('midtrans.server_key');
        $hashed = hash("sha512", $request->order_id.$request->status_code.$request->gross_amount.$serverKey);

        if($hashed == $request->signature_key){
            if($request->transaction_status == 'capture' || $request->transaction_status == 'settlement'){
                $order = Order::find($request->order_id);
                $order->update(['status' => 'Paid']);
            }
        }
    }
}