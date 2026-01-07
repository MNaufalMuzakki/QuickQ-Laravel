@extends('layout')

@section('content')
<div class="container mx-auto px-6 py-12">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-lg border border-slate-100">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('tenant.dashboard') }}" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-slate-800">Edit Menu Makanan</h1>
        </div>

        <form action="{{ route('tenant.product.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT') <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi (Opsional)</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Foto Menu</label>
                
                @if($product->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-24 h-24 object-cover rounded-xl border border-slate-200">
                        <span class="text-xs text-slate-400 ml-2">Foto saat ini</span>
                    </div>
                @endif

                <div class="relative border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:bg-slate-50 transition cursor-pointer group">
                    <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="text-slate-500 group-hover:text-blue-600 transition">
                        <i class="fas fa-camera text-2xl mb-2"></i>
                        <p class="text-sm font-semibold">Ganti Foto (Opsional)</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection