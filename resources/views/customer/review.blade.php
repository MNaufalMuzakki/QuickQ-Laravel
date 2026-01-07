@extends('layout')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="max-w-md w-full bg-white p-8 rounded-3xl shadow-xl border border-slate-100">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Beri Ulasan</h2>
            <p class="text-slate-500 text-sm mt-1">{{ $order->items->first()->product->tenant->name }}</p>
        </div>

        <form action="{{ route('customer.review.store', $order->id) }}" method="POST">
            @csrf
            
            <div class="flex justify-center gap-2 mb-6 flex-row-reverse">
                @for($i=5; $i>=1; $i--)
                <input type="radio" name="rating" id="star{{$i}}" value="{{$i}}" class="peer hidden" required>
                <label for="star{{$i}}" class="text-3xl text-slate-300 cursor-pointer peer-checked:text-yellow-400 hover:text-yellow-400 peer-hover:text-yellow-400 transition">
                    <i class="fas fa-star"></i>
                </label>
                @endfor
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Komentar (Opsional)</label>
                <textarea name="comment" rows="3" class="w-full border border-slate-200 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Makanannya enak? Pelayanannya ramah?"></textarea>
            </div>

            <button type="submit" class="w-full py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition">
                Kirim Ulasan
            </button>
            <a href="{{ route('customer.history') }}" class="block text-center text-slate-400 text-sm mt-4 hover:text-slate-600">Batal</a>
        </form>
    </div>
</div>
@endsection