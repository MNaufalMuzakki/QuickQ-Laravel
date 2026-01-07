<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', // Tambahkan 'role' disini
    ];

    // Helper untuk cek role
    public function isTenant() { return $this->role === 'tenant'; }
    public function isCustomer() { return $this->role === 'customer'; }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    // Relasi: User bisa punya satu Tenant (Kalau dia penjual)
    public function tenant()
    {
        return $this->hasOne(Tenant::class);
    }
}