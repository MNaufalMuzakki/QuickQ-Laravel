@extends('layout')

@section('content')
<div class="container mx-auto px-6 py-12">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-lg border border-slate-100">
        
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('tenant.dashboard') }}" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-slate-800">Edit Profil Toko</h1>
        </div>

        <form action="{{ route('tenant.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT') 
            
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Toko</label>
                <input type="text" name="name" value="{{ old('name', $tenant->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Foto Banner Toko</label>
                
                @if($tenant->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $tenant->image) }}" class="w-full h-32 object-cover rounded-xl border border-slate-200">
                        <p class="text-xs text-slate-500 mt-1">*Gambar saat ini</p>
                    </div>
                @endif

                <div class="relative border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:bg-slate-50 transition cursor-pointer group">
                    <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="text-slate-500 group-hover:text-blue-600 transition">
                        <i class="fas fa-cloud-upload-alt text-3xl mb-2"></i>
                        <p class="text-sm font-semibold">Klik untuk ganti foto</p>
                        <p class="text-xs text-slate-400">JPG, PNG, Max 2MB</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition" placeholder="Contoh: Spesialis Masakan Padang Autentik...">{{ old('description', $tenant->description) }}</textarea>
            </div>

            <button type="submit" class="w-full py-3 bg-slate-900 text-white font-bold rounded-xl shadow-lg hover:bg-blue-600 hover:-translate-y-1 transition-all duration-300">
                Simpan Perubahan
            </button>

        </form>
    </div>
</div>
@endsection