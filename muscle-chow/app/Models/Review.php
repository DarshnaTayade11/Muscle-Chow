<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['product_id', 'rating', 'review', 'name', 'email'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
