<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'product_id',
        'order_number',
        'customer_name',
        'customer_phone',
        'delivery_address',
        'delivery_zone',
        'delivery_charge',
        'subtotal',
        'discount',
        'total_amount',
        'package_name',
        'status',
        'note',
        'ip_address',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
