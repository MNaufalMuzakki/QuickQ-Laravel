@extends('layout')

@section('content')
<div class="container mx-auto px-6 py-12">
    
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('customer.index') }}" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-slate-800">Riwayat Pesanan</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-xl"></i> 
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid gap-6 max-w-3xl mx-auto">
        @forelse($orders as $order)
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition duration-300 relative overflow-hidden group">
            
            <div class="absolute left-0 top-0 bottom-0 w-1.5 
                {{ $order->status == 'paid' ? 'bg-blue-500' : 
                  ($order->status == 'process' ? 'bg-orange-500' : 
                  ($order->status == 'ready' ? 'bg-green-500' : 
                  ($order->status == 'done' ? 'bg-slate-400' : 'bg-slate-300'))) }}">
            </div>

            <div class="flex flex-col md:flex-row justify-between md:items-start gap-4 mb-6 pl-4">
                <div>
                        <div class="flex items-center gap-3 mb-1">
                            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded">
                                {{ $order->order_code }}
                            </span>
                            <span class="text-xs text-slate-400">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-bold text-slate-800">
                                {{ $order->tenant->name ?? 'Tenant Toko' }}
                            </h3>
                            
                            <span class="bg-blue-50 text-blue-600 border border-blue-100 text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1">
                                <i class="fas fa-store"></i> 
                                {{ $order->tenant->booth_code ?? '-' }}
                            </span>
                        </div>
                    </div>

                @php
                    $statusLabel = [
                        'pending' => ['Menunggu Bayar', 'bg-slate-100 text-slate-500'],
                        'paid'    => ['Pesanan Diterima', 'bg-blue-100 text-blue-600'],
                        'process' => ['Sedang Dimasak', 'bg-orange-100 text-orange-600'],
                        'ready'   => ['Siap Diambil', 'bg-green-100 text-green-600'],
                        'done'    => ['Selesai', 'bg-slate-100 text-slate-500'],
                    ];
                    $currStatus = $statusLabel[$order->status] ?? ['Unknown', 'bg-slate-100'];
                @endphp
                <span class="{{ $currStatus[1] }} px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide flex items-center gap-2 w-fit">
                    @if($order->status == 'process') <i class="fas fa-fire animate-pulse"></i>
                    @elseif($order->status == 'ready') <i class="fas fa-bell animate-swing"></i>
                    @elseif($order->status == 'done') <i class="fas fa-check"></i>
                    @endif
                    {{ $currStatus[0] }}
                </span>
            </div>

            <div class="bg-slate-50 rounded-xl p-4 mb-4 pl-6">
                <ul class="space-y-3">
                    @foreach($order->items as $item)
                    <li class="flex justify-between text-sm">
                        <div class="flex gap-3">
                            <span class="font-bold text-slate-700">{{ $item->quantity }}x</span>
                            <span class="text-slate-600">{{ $item->product->name }}</span>
                        </div>
                        <span class="font-semibold text-slate-500">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex justify-between items-center pl-4 border-t border-slate-100 pt-4">
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase">Total Pembayaran</p>
                    <p class="text-xl font-bold text-slate-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>

                <div class="flex gap-2">
                    @if($order->status == 'pending')
                        <a href="{{ route('customer.payment', ['order' => $order]) }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition">
                            Bayar Sekarang
                        </a>

                    @elseif($order->status == 'ready')
                        <div class="text-right">
                            <p class="text-xs text-green-600 font-bold">Silakan ambil pesanan di kasir!</p>
                            <span class="text-2xl font-bold text-slate-200 opacity-20 absolute bottom-4 right-4">
                                #{{ substr($order->order_code, -4) }}
                            </span>
                        </div>

                    @elseif($order->status == 'done')
                        @if(!$order->review)
                            <a href="{{ route('customer.review.create', $order->id) }}" class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-lg text-sm font-bold hover:bg-yellow-200 transition">
                                <i class="fas fa-star mr-1"></i> Nilai
                            </a>
                        @else
                            <span class="bg-slate-100 text-slate-400 px-4 py-2 rounded-lg text-xs font-bold border border-slate-200">
                                <i class="fas fa-check mr-1"></i> Dinilai
                            </span>
                        @endif

                        <form action="{{ route('customer.history.hide', $order->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat ini?');">
                            @csrf @method('PATCH')
                            <button type="submit" class="bg-red-50 text-red-400 px-3 py-2 rounded-lg text-sm hover:bg-red-100 transition" title="Hapus Riwayat">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-16">
            <div class="w-32 h-32 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300 text-5xl">
                <i class="fas fa-receipt"></i>
            </div>
            <h3 class="text-slate-800 font-bold text-xl mb-2">Belum ada riwayat</h3>
            <p class="text-slate-500 mb-6">Yuk pesan makanan lezat sekarang!</p>
            <a href="{{ route('customer.index') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-blue-700 transition">
                Cari Makanan
            </a>
        </div>
        @endforelse
    </div>
</div>
@endsection