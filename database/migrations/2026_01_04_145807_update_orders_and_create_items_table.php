<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Update tabel orders (Pakai pengecekan if biar aman)
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'customer_name')) {
                $table->string('customer_name')->after('user_id');
            }
            if (!Schema::hasColumn('orders', 'snap_token')) {
                $table->string('snap_token')->nullable()->after('status');
            }
            // Hapus kolom lama jika ada
            if (Schema::hasColumn('orders', 'product_id')) {
                $table->dropColumn(['product_id', 'quantity']); 
            }
        });

        // 2. Buat tabel order_items (HAPUS DULU KALAU ADA, BIAR FRESH)
        Schema::dropIfExists('order_items'); // <--- Baris Sakti: Hapus tabel lama yg cacat
        
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained();
            $table->integer('quantity'); // <--- WAJIB ADA INI
            $table->decimal('price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
    }
};