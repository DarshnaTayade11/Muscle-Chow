<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class newcollectionModel extends Model
{
    protected $table = 'new_collections';
    protected $fillable = ['name'];

    public function products()
    {
        return $this->hasMany(Product::class, 'newcollection_id');
    }
}
