<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'order_number',
        'billing_data',
        'shipping_data',
        'subtotal',
        'discount',
        'total',
        'status',
        'payment_method',
        'payment_id'
    ];

    protected $casts = [
        'billing_data' => 'array',
        'shipping_data' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class, 'customer_id');
    }
    
}
