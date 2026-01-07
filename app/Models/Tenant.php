<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'user_id', 
        'name', 
        'booth_code', 
        'description', 
        'image', 
        'is_open'
    ];

    // Relasi ke Review (Pakai tanda backslash \ biar alamatnya lengkap)
   

    // Relasi: Tenant dimiliki oleh 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Tenant punya banyak Produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }

}