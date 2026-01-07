<?php

namespace App\Models; // <--- Cek tulisan ini

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    
    // Walaupun kita pakai cara manual di atas, ini tetap penting buat query
    protected $fillable = ['order_id', 'user_id', 'tenant_id', 'rating', 'comment'];

    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }
}