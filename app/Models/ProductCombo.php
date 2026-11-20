<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCombo extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'package_key',
        'quantity',
        'original_price',
        'sale_price',
        'badge',
        'gift_text',
        'is_free_delivery',
        'is_default',
        'sort_order',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
