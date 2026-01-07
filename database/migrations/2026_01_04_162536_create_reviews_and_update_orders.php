<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. BUAT TABEL REVIEWS (Versi Lengkap & Benar)
        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained();   // PENTING: Tadi ini hilang
                $table->foreignId('tenant_id')->constrained(); // PENTING: Ini juga
                $table->integer('rating'); // 1-5
                $table->text('comment')->nullable();
                $table->timestamps();
            });
        }

        // 2. UPDATE TABEL ORDERS (Tambah kolom hidden)
        Schema::table('orders', function (Blueprint $table) {
            // Cek dulu biar gak error kalau dijalankan ulang
            if (!Schema::hasColumn('orders', 'is_hidden_by_customer')) {
                $table->boolean('is_hidden_by_customer')->default(false);
            }
            if (!Schema::hasColumn('orders', 'is_hidden_by_tenant')) {
                $table->boolean('is_hidden_by_tenant')->default(false);
            }
            
            // OPSIONAL: Ubah status jadi string jika sebelumnya enum bermasalah
            // $table->string('status')->change(); 
            // (Baris di atas butuh library dbal, kalau error abaikan saja)
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
        
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['is_hidden_by_customer', 'is_hidden_by_tenant']);
        });
    }
};