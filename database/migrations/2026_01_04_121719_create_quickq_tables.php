<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Users (Menyimpan Customer & Pemilik Tenant)
        // Kita modifikasi tabel users bawaan Laravel, atau buat baru kalau mau fresh
        // Asumsi: Kita pakai tabel users bawaan tapi tambah kolom role
        
        // 2. Tabel Tenants (Data Toko/Booth)
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pemilik toko
            $table->string('name'); // Nama Booth (Cth: Burger Bangor)
            $table->string('booth_code')->unique(); // Kode Booth (Cth: B01)
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_open')->default(true);
            $table->timestamps();
        });

        // 3. Update Tabel Products (Tambahkan tenant_id)
        // Hapus table products lama dulu kalau ada, atau create baru
        Schema::dropIfExists('products'); 
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade'); // Produk milik siapa?
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('image')->nullable();
            $table->enum('status', ['available', 'sold_out'])->default('available');
            $table->timestamps();
        });

        // 4. Tabel Carts (Keranjang Belanja - Persistent di DB)
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Customer
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade'); // Biar tau ini keranjang toko mana
            $table->integer('qty')->default(1);
            $table->timestamps();
        });

        // 5. Update Tabel Orders (Lebih Komplit)
        Schema::dropIfExists('orders');
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Customer
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade'); // Tenant
            
            $table->string('order_code')->unique(); // Format: ORD-B01-001
            $table->string('customer_name'); // Nama pemesan (bisa beda sama akun)
            
            // Info Pengiriman
            $table->enum('order_type', ['pickup', 'delivery']);
            $table->string('pickup_time')->nullable();
            $table->text('delivery_address')->nullable();
            $table->decimal('delivery_fee', 10, 2)->default(0);
            
            $table->decimal('total_price', 12, 2);
            $table->string('snap_token')->nullable(); // Midtrans
            
            // Status Pesanan
            // pending: belum bayar
            // paid: sudah bayar, menunggu konfirmasi tenant
            // process: tenant sedang memasak
            // ready: pesanan siap diambil/diantar
            // completed: selesai
            $table->enum('status', ['pending', 'paid', 'process', 'ready', 'completed', 'cancelled'])->default('pending');
            
            $table->timestamps();
        });

        // 6. Tabel Order Items (Detail barang apa saja yg dibeli di order itu)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Simpan ID produk
            $table->string('product_name'); // Simpan nama (jaga2 kalau produk dihapus)
            $table->decimal('price', 12, 2); // Simpan harga saat beli
            $table->integer('qty');
            $table->timestamps();
        });

        // 7. Tabel Feedback / Reviews
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->integer('rating')->default(5);
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('products');
        Schema::dropIfExists('tenants');
    }
};