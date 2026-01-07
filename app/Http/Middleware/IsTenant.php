<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek Login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Cek Role: Apakah dia Tenant?
        if (Auth::user()->role === 'tenant') {
            return $next($request); // Berhasil masuuk
        }

        // 3. Jika bukan, lempar balik ke marketplace
        return redirect()->route('customer.index')->with('error', 'Anda login sebagai Customer, tidak bisa akses menu Tenant.');
    }
}