<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi massal
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_image',
        'product_description', 
        'price',
        'quantity',
        'subtotal',
        'attributes'
    ];

    /**
     * Tipe data untuk casting
     */
    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'attributes' => 'array',
    ];

    /**
     * Relasi ke Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi ke Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Hitung subtotal otomatis
     */
    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            // Jika subtotal kosong, hitung dari price * quantity
            if (empty($model->subtotal)) {
                $model->subtotal = $model->price * $model->quantity;
            }
        });
    }

    /**
     * Format harga untuk display
     */
    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Format subtotal untuk display  
     */
    public function getFormattedSubtotalAttribute()
    {
        return '$' . number_format($this->subtotal, 2);
    }
}