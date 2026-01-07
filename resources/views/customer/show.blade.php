@extends('layout')

@section('content')
<div class="relative bg-slate-900 h-64">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-900 to-slate-800 opacity-90"></div>
    
    <div class="absolute top-6 left-6 z-20">
        <a href="{{ route('customer.index') }}" class="flex items-center gap-2 text-white/80 hover:text-white transition font-semibold bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="container mx-auto px-6 h-full flex items-end pb-8 relative z-10">
        <div class="flex items-end gap-6">
            <div class="w-24 h-24 bg-white rounded-2xl p-1 shadow-xl -mb-4 overflow-hidden relative group">
                @if($tenant->image) 
                    <img src="{{ asset('storage/' . $tenant->image) }}" class="w-full h-full object-cover rounded-xl">
                @else 
                    <div class="w-full h-full bg-blue-600 rounded-xl flex items-center justify-center text-white text-4xl font-bold">
                        {{ substr($tenant->name, 0, 1) }}
                    </div> 
                @endif
                
                @if(!$tenant->is_open)
                    <div class="absolute inset-0 bg-black/60 rounded-xl flex items-center justify-center backdrop-blur-[1px]">
                        <i class="fas fa-lock text-white text-2xl"></i>
                    </div>
                @endif
            </div>

            <div class="text-white mb-2">
                <h1 class="text-3xl font-bold mb-1">{{ $tenant->name }}</h1>
                <div class="flex items-center gap-4 text-sm text-slate-300">
                    
                    @if($tenant->is_open)
                        <span class="bg-green-500 text-white px-2 py-0.5 rounded text-xs font-bold flex items-center gap-1 shadow-lg shadow-green-500/20">
                            <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span> BUKA
                        </span>
                    @else
                        <span class="bg-red-500 text-white px-2 py-0.5 rounded text-xs font-bold flex items-center gap-1 shadow-lg shadow-red-500/20">
                            <i class="fas fa-lock text-[10px]"></i> TUTUP
                        </span>
                    @endif

                    <span><i class="fas fa-map-marker-alt text-blue-400"></i> Booth {{ $tenant->booth_code }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto px-6 py-12 pb-24"> 
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-slate-800">Menu Tersedia</h2>
        @if(!$tenant->is_open)
            <div class="text-xs text-red-500 font-bold bg-red-50 px-3 py-1 rounded-lg border border-red-100">
                <i class="fas fa-info-circle mr-1"></i> Toko sedang tutup, tidak bisa memesan.
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
        @php 
            $cart = session('cart', []);
            $qty = isset($cart[$product->id]) ? $cart[$product->id]['quantity'] : 0;
        @endphp
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-lg transition flex flex-col h-full group {{ !$tenant->is_open ? 'opacity-70 grayscale-[0.5]' : '' }}">
            
            <div class="h-40 bg-slate-200 relative overflow-hidden">
                @if($product->image) 
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"> 
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                        <i class="fas fa-image text-4xl"></i>
                    </div>
                @endif
            </div>

            <div class="p-4 flex-1 flex flex-col">
                <h3 class="font-bold text-slate-800 text-lg mb-1">{{ $product->name }}</h3>
                <p class="text-xs text-slate-500 line-clamp-2 mb-3 flex-1">{{ $product->description }}</p>
                
                <div class="flex justify-between items-center mt-auto">
                    <span class="text-blue-600 font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    
                    @auth
                        <div id="btn-container-{{ $product->id }}">
                            @if($tenant->is_open)
                                @if($qty > 0)
                                    <div class="flex items-center bg-slate-100 rounded-lg">
                                        <button onclick="updateCart('{{ $product->id }}', 'minus')" class="w-8 h-8 flex items-center justify-center text-red-500 hover:bg-red-100 rounded-l-lg transition font-bold">-</button>
                                        <span class="w-8 text-center text-sm font-bold text-slate-800" id="qty-{{ $product->id }}">{{ $qty }}</span>
                                        <button onclick="updateCart('{{ $product->id }}', 'plus')" class="w-8 h-8 flex items-center justify-center text-green-600 hover:bg-green-100 rounded-r-lg transition font-bold">+</button>
                                    </div>
                                @else
                                    <button onclick="updateCart('{{ $product->id }}', 'plus')" class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition shadow-lg shadow-blue-500/30">
                                        Tambah
                                    </button>
                                @endif
                            @else
                                <button disabled class="px-4 py-2 bg-slate-200 text-slate-400 text-xs font-bold rounded-lg cursor-not-allowed flex items-center gap-1">
                                    <i class="fas fa-ban"></i> Tutup
                                </button>
                            @endif
                        </div>
                    @endauth
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-4 text-center py-12 text-slate-400 bg-slate-50 rounded-2xl border-dashed border-2 border-slate-200">
            <i class="fas fa-utensils text-4xl mb-3 text-slate-300"></i>
            <p>Belum ada menu yang tersedia.</p>
        </div>
        @endforelse
    </div>
</div>

<div id="floating-cart" class="fixed bottom-6 right-6 z-40 {{ count(session('cart', [])) > 0 ? '' : 'hidden' }} transition-all duration-300 transform hover:scale-105">
    <button onclick="openCartModal()" class="bg-slate-900 text-white px-6 py-4 rounded-full shadow-2xl flex items-center gap-4 border-2 border-white/20">
        <div class="relative">
            <i class="fas fa-shopping-basket text-xl"></i>
            <span id="floating-qty" class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-slate-900">
                {{ array_sum(array_column(session('cart', []), 'quantity')) }}
            </span>
        </div>
        <div class="text-left">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total Bayar</p>
            @php
                $total = 0;
                foreach(session('cart', []) as $i) $total += $i['price'] * $i['quantity'];
            @endphp
            <p id="floating-total" class="font-bold text-lg leading-none">Rp {{ number_format($total, 0, ',', '.') }}</p>
        </div>
        <i class="fas fa-chevron-up ml-2 animate-bounce"></i>
    </button>
</div>

<div id="cartModal" class="fixed inset-0 z-50 hidden flex items-end md:items-center justify-center">
    
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity z-40" onclick="closeCartModal()"></div>
    
    <div class="bg-white w-full rounded-t-3xl shadow-2xl relative z-50 p-6 md:w-full md:max-w-md md:rounded-3xl transform transition-all duration-300 translate-y-0">
        
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-slate-900">Rincian Pesanan</h3>
            <button type="button" onclick="closeCartModal()" class="w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-200 hover:text-red-500 transition cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="cart-items-list" class="max-h-[60vh] overflow-y-auto mb-6 space-y-3 pr-2 custom-scrollbar">
            </div>

        <form action="{{ route('cart.checkout') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Pesanan Atas Nama</label>
                <div class="relative group">
                    <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition"></i>
                    <input type="text" name="customer_name" required value="{{ Auth::user()->name }}" 
                           class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition shadow-sm"
                           placeholder="Masukkan nama pemesan...">
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4 mb-2">
                <div class="flex justify-between items-center text-lg font-bold text-slate-900 mb-4">
                    <span>Total Tagihan</span>
                    <span id="modal-total-price" class="text-blue-600">Rp 0</span>
                </div>

                @if($tenant->is_open)
                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold rounded-xl shadow-lg hover:shadow-blue-500/50 hover:scale-[1.02] active:scale-95 transition-all flex justify-center items-center gap-2 cursor-pointer">
                        <span>Pesan & Bayar</span> <i class="fas fa-arrow-right"></i>
                    </button>
                @else
                    <button type="button" disabled class="w-full py-4 bg-slate-200 text-slate-400 font-bold rounded-xl flex justify-center items-center gap-2 cursor-not-allowed">
                        <i class="fas fa-lock"></i> <span>Toko Tutup</span>
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>

<script>
    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    function updateCart(productId, action) {
        fetch('{{ route("cart.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: productId, action: action })
        })
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById(`btn-container-${productId}`);
            let itemQty = data.cart[productId] ? data.cart[productId].quantity : 0;

            // LOGIC JS: Hanya update tampilan tombol jika toko BUKA
            // Karena jika TUTUP, tombol sudah didisable dari server (PHP)
            @if($tenant->is_open)
                if (itemQty > 0) {
                    container.innerHTML = `
                        <div class="flex items-center bg-slate-100 rounded-lg">
                            <button onclick="updateCart('${productId}', 'minus')" class="w-8 h-8 flex items-center justify-center text-red-500 hover:bg-red-100 rounded-l-lg transition font-bold">-</button>
                            <span class="w-8 text-center text-sm font-bold text-slate-800">${itemQty}</span>
                            <button onclick="updateCart('${productId}', 'plus')" class="w-8 h-8 flex items-center justify-center text-green-600 hover:bg-green-100 rounded-r-lg transition font-bold">+</button>
                        </div>`;
                } else {
                    container.innerHTML = `
                        <button onclick="updateCart('${productId}', 'plus')" class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition shadow-lg shadow-blue-500/30">
                            Tambah
                        </button>`;
                }
            @endif

            if (data.totalQty > 0) {
                document.getElementById('floating-cart').classList.remove('hidden');
                document.getElementById('floating-qty').innerText = data.totalQty;
                document.getElementById('floating-total').innerText = formatRupiah(data.totalPrice);
                updateModalContent(data.cart, data.totalPrice);
            } else {
                document.getElementById('floating-cart').classList.add('hidden');
            }
        });
    }

    function openCartModal() {
        fetch('{{ route("cart.update") }}', { 
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ id: 0, action: 'check' }) 
        })
        .then(res => res.json())
        .then(data => {
            updateModalContent(data.cart, data.totalPrice);
            document.getElementById('cartModal').classList.remove('hidden');
        });
    }

    function closeCartModal() {
        document.getElementById('cartModal').classList.add('hidden');
    }

    function updateModalContent(cart, totalPrice) {
        let html = '';
        for (const [key, item] of Object.entries(cart)) {
            html += `
                <div class="flex justify-between items-center bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">${item.name}</h4>
                        <p class="text-blue-600 font-bold text-xs">${formatRupiah(item.price)} x ${item.quantity}</p>
                    </div>
                    <div class="font-bold text-slate-800">
                        ${formatRupiah(item.price * item.quantity)}
                    </div>
                </div>
            `;
        }
        document.getElementById('cart-items-list').innerHTML = html;
        document.getElementById('modal-total-price').innerText = formatRupiah(totalPrice);
    }
</script>
@endsection