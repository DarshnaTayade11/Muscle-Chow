<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Sizes;
class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'sku', 'size', 'quantity', 'price', 'total'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
{
    return $this->belongsTo(Product::class, 'sku', 'sku');
}

 
public function size()
    {
        return $this->belongsTo(Sizes::class, 'size', 'id');
    }

}
