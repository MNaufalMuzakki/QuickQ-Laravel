<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'user_id',
        'tenant_id',
        'customer_name',
        'total_price',
        'status',
        'snap_token',
        'is_hidden_by_customer', // PENTING: Untuk fitur hapus riwayat customer
        'is_hidden_by_tenant'    // PENTING: Untuk fitur hapus riwayat tenant
    ];

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Item Keranjang
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // Accessor: Ambil nama customer dari User jika kolom customer_name kosong
    public function getCustomerNameAttribute($value)
    {
        return $value ?? $this->user->name;
    }
}