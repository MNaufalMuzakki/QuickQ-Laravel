@extends('layout')

@section('content')

<section class="relative bg-white overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute top-40 -left-20 w-72 h-72 bg-cyan-100 rounded-full blur-3xl opacity-50"></div>
    </div>

    <div class="container mx-auto px-6 pt-16 pb-24 relative z-10 text-center">
        
        <span class="inline-block py-1 px-3 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold mb-4 border border-blue-100">
            👋 Selamat Datang di Market Day
        </span>
        <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 mb-6 leading-tight">
            Lapar? Atau Mau Jualan? <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-500">
                Semua Ada di QuickQ
            </span>
        </h1>
        <p class="text-slate-500 text-lg md:text-xl max-w-2xl mx-auto mb-12">
            Platform pemesanan makanan digital yang mempermudah transaksi antara Pengunjung dan Tenant. Tanpa antre, bayar sat-set!
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            
            <div class="group relative bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-slate-100 overflow-hidden cursor-pointer">
                <div class="absolute top-0 right-0 bg-blue-50 w-32 h-32 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-20 h-20 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <i class="fas fa-user-astronaut"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-2">Saya Pengunjung</h3>
                    <p class="text-slate-500 mb-8 text-center">
                        Ingin jajan enak? Jelajahi menu dari berbagai tenant, pesan, dan bayar secara digital.
                    </p>
                    
                    <a href="{{ route('login') }}" class="w-full py-3 px-6 rounded-xl bg-slate-50 text-slate-700 font-bold hover:bg-blue-600 hover:text-white transition-all duration-300 flex items-center justify-center gap-2">
                        Mulai Belanja <i class="fas fa-arrow-right"></i>
                    </a>
                    
                    <div class="mt-4 text-sm text-slate-400">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Daftar Customer</a>
                    </div>
                </div>
            </div>

            <div class="group relative bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-8 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-slate-700 overflow-hidden cursor-pointer">
                <div class="absolute top-0 right-0 bg-white/10 w-32 h-32 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                
                <div class="relative z-10 flex flex-col items-center text-white">
                    <div class="w-20 h-20 bg-white/10 text-cyan-400 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm backdrop-blur-sm group-hover:bg-cyan-500 group-hover:text-white transition-colors duration-300">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Saya Penjual (Tenant)</h3>
                    <p class="text-slate-300 mb-8 text-center">
                        Kelola menu, terima pesanan masuk, dan atur status orderan langsung dari dashboard toko.
                    </p>
                    
                    <a href="{{ route('login') }}" class="w-full py-3 px-6 rounded-xl bg-white/10 text-white font-bold hover:bg-cyan-500 transition-all duration-300 flex items-center justify-center gap-2 backdrop-blur-sm">
                        Masuk Dashboard <i class="fas fa-arrow-right"></i>
                    </a>
                    
                    <div class="mt-4 text-sm text-slate-400">
                        Ingin buka booth? <a href="{{ route('register') }}" class="text-cyan-400 font-semibold hover:underline">Daftar Tenant</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection