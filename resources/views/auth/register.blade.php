@extends('layout')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 -mt-20 relative">
    
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-pulse"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-cyan-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-pulse animation-delay-2000"></div>

    <div class="max-w-md w-full space-y-8 bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/50 relative z-10">
        
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-slate-900">Buat Akun Baru</h2>
            <p class="mt-2 text-sm text-slate-500">
                Pilih peranmu untuk memulai pengalaman di QuickQ
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl mb-6 text-left">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-bold text-red-800">Ups! Ada masalah:</h3>
                        <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form class="mt-4 space-y-4" action="{{ route('register') }}" method="POST">
            @csrf
            
            <label class="block text-sm font-medium text-slate-700 mb-2 ml-1">Saya ingin mendaftar sebagai:</label>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <input type="radio" name="role" id="role_customer" value="customer" class="peer hidden" checked>
                    <label for="role_customer" class="flex flex-col items-center justify-center p-4 rounded-2xl border-2 border-slate-100 bg-slate-50 cursor-pointer hover:bg-white peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 peer-checked:shadow-md transition-all duration-200">
                        <i class="fas fa-user mb-2 text-2xl"></i>
                        <span class="font-bold text-sm">Pengunjung</span>
                    </label>
                </div>
                
                <div>
                    <input type="radio" name="role" id="role_tenant" value="tenant" class="peer hidden">
                    <label for="role_tenant" class="flex flex-col items-center justify-center p-4 rounded-2xl border-2 border-slate-100 bg-slate-50 cursor-pointer hover:bg-white peer-checked:border-cyan-500 peer-checked:bg-cyan-50 peer-checked:text-cyan-700 peer-checked:shadow-md transition-all duration-200">
                        <i class="fas fa-store mb-2 text-2xl"></i>
                        <span class="font-bold text-sm">Penjual</span>
                    </label>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1 ml-1">Nama Lengkap / Nama Toko</label>
                    <input name="name" type="text" value="{{ old('name') }}" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('name') border-red-500 @enderror" placeholder="Contoh: Budi Santoso">
                    @error('name') <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1 ml-1">Email Address</label>
                    <input name="email" type="email" value="{{ old('email') }}" required class="block w-full px-4 py-3 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('email') border-red-500 @enderror" placeholder="email@contoh.com">
                    @error('email') <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1 ml-1">Password</label>
                    <input name="password" type="password" required minlength="8" class="block w-full px-4 py-3 border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('password') border-red-500 @enderror" placeholder="Minimal 8 karakter">
                    @error('password') <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-slate-900 hover:bg-blue-600 hover:shadow-lg hover:-translate-y-1 transition-all duration-200 cursor-pointer">
                    Daftar Sekarang
                </button>
            </div>

            <div class="text-center mt-4">
                <p class="text-sm text-slate-600">
                    Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Masuk di sini</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection