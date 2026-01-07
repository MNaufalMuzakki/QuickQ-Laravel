<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // --- LOGIN ---
    public function showLoginForm() { return view('auth.login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email', 
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // REDIRECT SESUAI PERAN
            if ($user->role === 'tenant') {
                return redirect()->route('tenant.dashboard');
            } 
            return redirect()->route('customer.index');
        }

        return back()->with('error', 'Email atau Password salah!');
    }

    // --- REGISTER ---
    public function showRegisterForm() { return view('auth.register'); }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:customer,tenant' // Pastikan valuenya 'user' bukan 'customer' sesuai file register.blade.php kamu
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->role === 'tenant') {
            // --- LOGIKA KODE BOOTH SIMPEL ---
            $nextNumber = Tenant::count() + 1;
            $boothCode = 'B-' . sprintf('%02d', $nextNumber); // Hasil: B-01, B-02
            
            Tenant::create([
                'user_id' => $user->id,
                'name' => $user->name, // Default nama toko = nama user
                'booth_code' => $boothCode,
                'is_open' => true,
            ]);
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}