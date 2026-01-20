<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Foreign key ke orders
            $table->unsignedBigInteger('order_id');
            
            // Foreign key ke products (bisa null jika produk dihapus)
            $table->unsignedBigInteger('product_id')->nullable();
            
            // SNAPSHOT DATA - disimpan saat checkout
            $table->string('product_name');           // Nama produk saat checkout
            $table->string('product_image')->nullable(); // Gambar produk saat checkout
            $table->text('product_description')->nullable(); // Deskripsi saat checkout
            $table->decimal('price', 10, 2);          // Harga saat checkout
            $table->integer('quantity');              // Jumlah
            $table->decimal('subtotal', 10, 2);       // Harga * Quantity
            
            // Untuk atribut tambahan (warna, ukuran, dll)
            $table->json('attributes')->nullable();
            
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('order_id')
                  ->references('id')
                  ->on('orders')
                  ->onDelete('cascade');
                  
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('set null');
                  
            // Index untuk performa
            $table->index(['order_id']);
            $table->index(['product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};