<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'tenant_id', // <--- PENTING: Penanda pemilik produk
        'name', 
        'description', 
        'price', 
        'image', 
        'status'
    ];

    // Relasi: Produk ini milik satu Tenant
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}