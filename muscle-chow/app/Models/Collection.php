<?php



namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $fillable = ['name'];

    public function products()
    {
        return $this->hasMany(Product::class, 'collection_id');
    }
            public function threadCounts()
        {
            return $this->belongsToMany(ThreadCount::class, 'collection_thread_count');
        }

}

