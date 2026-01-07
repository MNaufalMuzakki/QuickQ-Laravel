<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickQ - Modern Food Court</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-slate-50 flex flex-col min-h-screen">

    <header class="glass-nav sticky top-0 z-50 transition-all duration-300 shadow-sm">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            
            <a href="{{ Auth::check() ? (Auth::user()->role == 'tenant' ? route('tenant.dashboard') : route('customer.index')) : url('/') }}" class="flex items-center gap-2 group">
                <div class="bg-gradient-to-br from-blue-600 to-cyan-500 text-white w-10 h-10 flex items-center justify-center rounded-xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-bolt text-lg"></i>
                </div>
                <span class="text-2xl font-bold text-slate-800 tracking-tight">Quick<span class="text-blue-600">Q</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-6">
                @auth
                    @if(Auth::user()->role == 'tenant')
                        <a href="{{ route('tenant.dashboard') }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-full font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-500/30 flex items-center gap-2">
                            <i class="fas fa-store"></i> Dashboard Toko
                        </a>
                    @else
                        <a href="{{ route('customer.index') }}" class="text-slate-600 font-medium hover:text-blue-600 transition">Marketplace</a>
                        <a href="{{ route('customer.history') }}" class="text-slate-600 font-medium hover:text-blue-600 transition">Riwayat</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="ml-2 w-10 h-10 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 font-bold hover:text-blue-600 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 bg-slate-900 text-white font-bold rounded-full hover:bg-slate-800 transition shadow-lg">Daftar Sekarang</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-grow relative">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-white pt-16 pb-8 mt-auto">
        <div class="container mx-auto px-6 text-center">
            <div class="mb-8">
                <span class="text-2xl font-bold tracking-tight">Quick<span class="text-blue-400">Q</span></span>
                <p class="text-slate-400 mt-2">Solusi Kantin Digital Masa Depan</p>
            </div>
            <div class="border-t border-slate-800 pt-8 text-slate-500 text-sm">
                &copy; {{ date('Y') }} QuickQ Project. Dibuat dengan Bismillah.
            </div>
        </div>
    </footer>

</body>
</html>