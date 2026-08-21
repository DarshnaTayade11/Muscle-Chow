<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Sizes;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sub_category_id',
        'name',
        'meal_name',
        'slug',
        'short_description',
        'description',
        'thumbnail',
        'banner_image',
        'price',
        'sale_price',
        'calories',
        'protein',
        'carbs',
        'fat',
        'weight',
        'meal_type',
        'is_featured',
        'is_popular',
        'is_new',
        'status'

    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
    // public function getSizesAttribute()
    // {
    //     $ids = array_filter(explode(',', $this->size_ids ?? ''));
    //     return Sizes::whereIn('id', $ids)->get();
    // }
    public function variants()
    {
        return $this->hasMany(ProductSizeVariant::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function newCollectionRel()
    {
        return $this->belongsTo(newcollectionModel::class, 'newcollection_id');
    }
  
// public function color()
//     {
//         return $this->belongsTo(Color::class, 'color_id', 'id');
//     }

}
