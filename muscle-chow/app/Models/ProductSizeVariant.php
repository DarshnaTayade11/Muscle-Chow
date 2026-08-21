<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSizeVariant extends Model
{
    protected $fillable = [
        'product_id',
        'size_id',
        'price',
        'discount_price',
        'stock',
        'sku',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function size()
    {
        return $this->belongsTo(Sizes::class, 'size_id');
    }
}
