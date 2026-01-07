@extends('layout')

@section('content')
<div class="relative bg-gradient-to-r from-blue-700 to-cyan-600 pb-24 pt-12">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -mr-16 -mt-16 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-40 h-40 bg-white opacity-10 rounded-full -ml-10 -mb-10 blur-2xl"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6 text-white">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <h1 class="text-3xl font-bold">{{ $tenant->name }}</h1>
                    <a href="{{ route('tenant.profile.edit') }}" class="text-white/70 hover:text-white bg-white/10 hover:bg-white/20 w-8 h-8 rounded-full flex items-center justify-center transition" title="Edit Profil">
                        <i class="fas fa-pen text-sm"></i>
                    </a>
                </div>
                <div class="flex items-center gap-3 text-blue-100 text-sm">
                    <span class="bg-white/20 backdrop-blur px-3 py-1 rounded-lg border border-white/30 font-mono">
                        <i class="fas fa-hashtag mr-1"></i> {{ $tenant->booth_code }}
                    </span>
                    
                    <form action="{{ route('tenant.toggleStatus') }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" 
                            class="px-3 py-1 rounded-lg border font-bold shadow-sm flex items-center gap-2 transition hover:scale-105 hover:shadow-md
                            {{ $tenant->is_open ? 'bg-green-500/90 border-green-400 text-white' : 'bg-red-500/90 border-red-400 text-white' }}"
                            title="Klik untuk mengubah status toko">
                            
                            <span class="w-2 h-2 bg-white rounded-full {{ $tenant->is_open ? 'animate-pulse' : '' }}"></span>
                            
                            {{ $tenant->is_open ? 'BUKA' : 'TUTUP' }}
                            
                            <i class="fas fa-{{ $tenant->is_open ? 'lock-open' : 'lock' }} text-[10px] opacity-70 ml-1"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="flex gap-3">
                <a href="{{ route('tenant.product.create') }}" class="bg-white text-blue-700 px-5 py-2.5 rounded-xl font-bold hover:bg-blue-50 transition shadow-lg shadow-blue-900/20">
                    <i class="fas fa-plus mr-2"></i> Tambah Menu
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto px-6 -mt-16 relative z-20 pb-12">
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-6 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-100 relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 rounded-bl-full -mr-5 -mt-5 transition-transform group-hover:scale-110"></div>
            <p class="text-slate-500 text-sm font-medium">Total Menu</p>
            <h3 class="text-3xl font-bold text-slate-800 mt-1">{{ $products->count() }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-100 relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-green-50 rounded-bl-full -mr-5 -mt-5 transition-transform group-hover:scale-110"></div>
            <p class="text-slate-500 text-sm font-medium">Pesanan Masuk</p>
            <h3 class="text-3xl font-bold text-slate-800 mt-1">{{ $orders->count() }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg shadow-slate-200/50 border border-slate-100 relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-orange-50 rounded-bl-full -mr-5 -mt-5 transition-transform group-hover:scale-110"></div>
            <p class="text-slate-500 text-sm font-medium">Pendapatan (Selesai)</p>
            <h3 class="text-3xl font-bold text-slate-800 mt-1">
                Rp {{ number_format($revenue, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-8 flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-slate-800">
                    <i class="fas fa-receipt text-blue-500 mr-2"></i> Pesanan Masuk
                </h2>
                <span class="bg-blue-100 text-blue-600 text-xs font-bold px-3 py-1 rounded-full">
                    {{ $orders->count() }} Menunggu
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($orders as $order)
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition duration-300 flex flex-col h-full relative overflow-hidden">
                    
                    <div class="absolute top-0 left-0 w-full h-1 
                        {{ $order->status == 'paid' ? 'bg-blue-500' : 
                          ($order->status == 'process' ? 'bg-orange-500' : 
                          ($order->status == 'ready' ? 'bg-green-500' : 
                          ($order->status == 'done' ? 'bg-slate-500' : 'bg-slate-300'))) }}">
                    </div>

                    <div class="flex justify-between items-start mb-3 mt-2">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="bg-slate-800 text-white text-[10px] font-bold px-2 py-0.5 rounded-md shadow-sm">
                                    #{{ $loop->iteration }}
                                </span>
                                <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded">
                                    {{ $order->order_code }}
                                </span>
                            </div>

                            <h4 class="font-bold text-slate-800 text-lg mt-1 truncate max-w-[150px]" title="{{ $order->customer_name }}">{{ $order->customer_name }}</h4>
                            
                            <div class="flex items-center gap-1 text-xs text-slate-400">
                                <i class="far fa-clock text-[10px]"></i> {{ $order->created_at->format('H:i') }} WIB
                            </div>
                        </div>
                        
                        @php
                            $st = match($order->status) {
                                'paid' => ['Masuk', 'bg-blue-100 text-blue-700'],
                                'process' => ['Masak', 'bg-orange-100 text-orange-700'],
                                'ready' => ['Siap', 'bg-green-100 text-green-700'],
                                'done' => ['Selesai', 'bg-slate-100 text-slate-700'],
                                default => ['Pending', 'bg-slate-100 text-slate-500']
                            };
                        @endphp
                        <span class="{{ $st[1] }} px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wide">
                            {{ $st[0] }}
                        </span>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-3 mb-4 flex-1 border border-slate-100/50 overflow-y-auto max-h-40 custom-scrollbar">
                        <ul class="space-y-2">
                            @foreach($order->items as $item)
                            <li class="flex justify-between text-sm items-start">
                                <div class="flex gap-2">
                                    <span class="font-bold text-slate-700 min-w-[20px]">{{ $item->quantity }}x</span>
                                    <span class="text-slate-600 leading-tight">{{ $item->product->name }}</span>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    @if($order->status == 'done' && $order->review)
                        <div class="mb-4 bg-yellow-50 border border-yellow-100 rounded-xl p-3 relative">
                            <div class="absolute -top-1.5 left-4 w-3 h-3 bg-yellow-50 border-t border-l border-yellow-100 transform rotate-45"></div>
                            
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-bold text-slate-700">Rating:</span>
                                <div class="flex text-yellow-400 text-[10px]">
                                    @for($i=1; $i<=5; $i++)
                                        @if($i <= $order->review->rating) <i class="fas fa-star"></i>
                                        @else <i class="far fa-star text-slate-300"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            @if($order->review->comment)
                                <p class="text-xs text-slate-600 italic">"{{ $order->review->comment }}"</p>
                            @else
                                <p class="text-[10px] text-slate-400 italic">(Tanpa komentar)</p>
                            @endif
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-100 mt-auto">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs text-slate-400 font-bold">Total</span>
                            <span class="font-bold text-slate-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>

                        @if($order->status == 'paid')
                            <form action="{{ route('tenant.order.updateStatus', ['id' => $order->id]) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="process">
                                <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
                                    <i class="fas fa-fire mr-1"></i> Masak
                                </button>
                            </form>
                        @elseif($order->status == 'process')
                            <form action="{{ route('tenant.order.updateStatus', ['id' => $order->id]) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="ready">
                                <button type="submit" class="w-full py-2 bg-orange-500 text-white rounded-lg text-sm font-bold hover:bg-orange-600 transition shadow-lg shadow-orange-500/20 animate-pulse">
                                    <i class="fas fa-bell mr-1"></i> Panggil
                                </button>
                            </form>
                        @elseif($order->status == 'ready')
                            <form action="{{ route('tenant.order.updateStatus', ['id' => $order->id]) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="done">
                                <button type="submit" class="w-full py-2 bg-green-600 text-white rounded-lg text-sm font-bold hover:bg-green-700 transition shadow-lg shadow-green-500/20">
                                    <i class="fas fa-check mr-1"></i> Selesai
                                </button>
                            </form>
                        @elseif($order->status == 'done')
                             <div class="flex gap-2 w-full">
                                <div class="flex-1 py-2 bg-slate-100 text-slate-500 rounded-lg text-sm font-bold text-center border border-slate-200 cursor-default">
                                    <i class="fas fa-check-double mr-1"></i> Selesai
                                </div>
                                
                                <form action="{{ route('tenant.order.hide', $order->id) }}" method="POST" onsubmit="return confirm('Sembunyikan pesanan selesai ini?');">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="h-full px-3 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition border border-red-100" title="Bersihkan dari daftar">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-1 md:col-span-2 bg-white rounded-3xl p-12 text-center border border-dashed border-slate-300">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 text-2xl">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <p class="text-slate-500 font-medium">Belum ada pesanan aktif.</p>
                </div>
                @endforelse
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-slate-800">Menu Saya</h2>
                <a href="{{ route('tenant.product.create') }}" class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition flex items-center justify-center font-bold" title="Tambah Menu Baru">
                    <i class="fas fa-plus text-xs"></i>
                </a>
            </div>

            <div class="space-y-6 max-h-[800px] overflow-y-auto pr-2 pb-10 custom-scrollbar">
                @forelse($products as $product)
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group overflow-hidden relative">
                    
                    <div class="h-48 relative overflow-hidden bg-slate-100">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-in-out">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-50 text-slate-300">
                                <i class="fas fa-image text-4xl"></i>
                            </div>
                        @endif

                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-xl shadow-sm text-sm font-extrabold text-blue-600 border border-white/50">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="p-5">
                        <div class="flex justify-between items-start mb-3">
                            <h4 class="font-bold text-slate-800 text-lg line-clamp-1 group-hover:text-blue-600 transition">{{ $product->name }}</h4>
                            
                            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <a href="{{ route('tenant.product.edit', $product->id) }}" class="text-slate-400 hover:text-blue-600 transition">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('tenant.product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-500 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <p class="text-slate-500 text-sm leading-relaxed line-clamp-3">
                            {{ $product->description ?? 'Tidak ada deskripsi.' }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center py-12 bg-white rounded-3xl border-2 border-dashed border-slate-200">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <p class="text-slate-400 font-medium">Belum ada menu.</p>
                    <a href="{{ route('tenant.product.create') }}" class="text-blue-600 font-bold text-sm mt-2 block hover:underline">Tambah Sekarang</a>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection