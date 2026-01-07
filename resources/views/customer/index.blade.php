@extends('layout')

@section('content')
<div class="relative bg-gradient-to-r from-blue-700 to-cyan-600 pb-32 pt-20 overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-10 rounded-full -mr-20 -mt-20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-white opacity-10 rounded-full -ml-20 -mb-20 blur-3xl"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10 text-center">
        <span class="inline-block py-1 px-4 rounded-full bg-white/10 text-white border border-white/20 text-xs font-bold uppercase tracking-wider mb-6 backdrop-blur-sm">
            Kantin Digital Masa Kini
        </span>
        
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 tracking-tight drop-shadow-sm">
            Mau Makan Apa <span class="text-cyan-200">Hari Ini?</span>
        </h1>
        
        <p class="text-blue-100 text-lg mb-10 max-w-2xl mx-auto leading-relaxed">
            Jelajahi tenant terbaik, pesan langsung dari HP, dan ambil pesanan tanpa perlu antre lama.
        </p>

        <form action="{{ route('customer.index') }}" method="GET" class="relative max-w-xl mx-auto group">
            
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                <i class="fas fa-search text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
            </div>
            
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="block w-full pl-12 pr-4 py-4 bg-white border-0 rounded-2xl shadow-xl shadow-blue-900/20 text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-white/30 transition-all duration-300" 
                   placeholder="Cari nama tenant dan temukan makanan favoritmu...">
            
            <div class="absolute inset-y-0 right-2 flex items-center">
                <button type="submit" class="bg-slate-900 text-white p-2.5 rounded-xl hover:bg-blue-600 transition-colors shadow-md cursor-pointer">
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>

    </div>
</div>

<div class="container mx-auto px-6 -mt-12 relative z-20 pb-16">
    
    @if($tenants->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-100 shadow-lg max-w-2xl mx-auto">
            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300 text-4xl animate-bounce">
                <i class="fas fa-store-slash"></i>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 mb-2">
                @if(request('search'))
                    Pencarian Tidak Ditemukan
                @else
                    Yah, Tenant Belum Buka
                @endif
            </h3>
            <p class="text-slate-500">
                @if(request('search'))
                    Tidak ada tenant atau menu yang cocok dengan "<strong>{{ request('search') }}</strong>".
                @else
                    Saat ini belum ada tenant yang aktif. Silakan kembali lagi nanti ya!
                @endif
            </p>
            @if(request('search'))
                <a href="{{ route('customer.index') }}" class="inline-block mt-4 text-blue-600 font-bold hover:underline">Lihat Semua Tenant</a>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($tenants as $tenant)
            <a href="{{ route('customer.show', $tenant->id) }}" class="group relative bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden flex flex-col h-full">
                
                <div class="h-48 relative overflow-hidden bg-slate-100">
                    @if($tenant->image)
                        <img src="{{ asset('storage/' . $tenant->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700 ease-in-out">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-blue-600 to-cyan-400 flex items-center justify-center relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                            <div class="absolute bottom-0 left-0 w-32 h-32 bg-black/10 rounded-full blur-2xl -ml-10 -mb-10"></div>
                            <span class="text-6xl font-extrabold text-white/90 drop-shadow-md select-none transform group-hover:scale-110 transition duration-500">
                                {{ substr($tenant->name, 0, 1) }}
                            </span>
                        </div>
                    @endif
                    
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md border border-white/50 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-800 shadow-sm flex items-center gap-1">
                        <i class="fas fa-map-marker-alt text-blue-500"></i> {{ $tenant->booth_code }}
                    </div>

                    <div class="absolute bottom-4 left-4">
                        <span class="bg-green-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-lg border border-white/20 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span> BUKA
                        </span>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                    <div class="mb-auto">
                        <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors line-clamp-1">
                            {{ $tenant->name }}
                        </h3>
                        <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed">
                            {{ $tenant->description ?? 'Menyediakan aneka makanan dan minuman lezat siap santap.' }}
                        </p>
                    </div>

                    <div class="mt-6 pt-6 border-t border-slate-100 flex items-center justify-between">
            
                        <span class="text-sm font-bold text-blue-600 flex items-center gap-1 group-hover:gap-2 transition-all">
                            Lihat Menu <i class="fas fa-arrow-right"></i>
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    @endif
</div>
@endsection