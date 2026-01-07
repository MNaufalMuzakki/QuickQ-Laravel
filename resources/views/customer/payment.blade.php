@extends('layout')

@section('content')
<div class="min-h-screen bg-slate-50 flex flex-col items-center justify-center py-12 px-6">
    
    <div class="bg-white p-8 rounded-3xl shadow-xl max-w-md w-full text-center relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-100 rounded-bl-full -mr-8 -mt-8 opacity-50"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-green-100 rounded-tr-full -ml-8 -mb-8 opacity-50"></div>

        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-600 text-3xl animate-bounce">
            <i class="fas fa-wallet"></i>
        </div>

        <h2 class="text-2xl font-bold text-slate-800 mb-2">Selesaikan Pembayaran</h2>
        <p class="text-slate-500 mb-6">Order ID: <span class="font-mono font-bold text-slate-700">{{ $order->order_code }}</span></p>

        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 mb-8">
            <p class="text-sm text-slate-500 mb-1">Total Tagihan</p>
            <h3 class="text-3xl font-bold text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h3>
        </div>

        <button id="pay-button" class="w-full py-4 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1">
            Bayar Sekarang
        </button>
        
        <p class="text-xs text-slate-400 mt-4">Klik tombol di atas untuk memilih metode pembayaran.</p>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script type="text/javascript">
    // Saat tombol Bayar ditekan
    document.getElementById('pay-button').onclick = function(){
        // SnapToken dikirim dari controller
        window.snap.pay('{{ $snapToken }}', {
            
            // Kalau Sukses Bayar -> Lapor ke Backend dulu
            onSuccess: function(result){
                // Arahkan ke route update status
                window.location.href = "/payment/success/" + "{{ $order->id }}";
            },
            
            // Kalau Pending (Misal: Tutup popup tapi belum bayar) -> Pindah ke Riwayat juga
            onPending: function(result){
                window.location.href = "{{ route('customer.history') }}";
            },
            
            // Kalau Error
            onError: function(result){
                alert("Pembayaran gagal!");
                window.location.href = "{{ route('customer.index') }}";
            }
        });
    };

    // Opsional: Langsung klik otomatis saat halaman dimuat (Auto Popup)
    // document.getElementById('pay-button').click();
</script>
@endsection