<?php

namespace App\Models;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BlogModel extends Model
{
    use HasFactory;
    protected $table = "blog";

    public static function recentblog($id)
    {
        //dd($id);// $recentBlogs = DB::select("SELECT * FROM blog WHERE id != ? ORDER BY id DESC LIMIT 2", [$id]);

        $recentblogs = DB::table('blog')
            ->where('id', '!=', $id)
            ->orderBy('id', 'desc')
             ->limit(4)
            ->get()
            ->toArray();


        return $recentblogs;
    }

    public static function createSlug($title, $id = null)
    {
        $slug =  Str::slug($title, '-'); // Convert title to a URL-friendly format
        $originalSlug = $slug; // Store original slug for reference
        $count = 0;

        while (DB::table('blog')->where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $count++;
            $slug = $originalSlug . '-' . $count; // Append a number
        }

        return $slug;
        
    }
}
