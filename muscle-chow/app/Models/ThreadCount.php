<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ThreadCount extends Model
{
    use HasFactory;

    protected $fillable = ['subcategory_id', 'value'];

    // public function subcategory()
    // {
    //     return $this->belongsTo(Subcategory::class);
    // }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'collection_thread_count');
    }
}
