<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Str;

class SubCategorySeeder extends Seeder
{
    public function run(): void
    {
        $freshMeals = Category::where('name', 'Fresh Meals')->first();

        if (!$freshMeals) {
            return;
        }

        $subCategories = [
            'Standard Meals',
            'Premium Meals',
            'Keto Meals',
            'Vegetarian & Vegan Meals',
            'Protein Packs & Breakfast',
            'Fruit & Vegetable Boxes',
        ];

        foreach ($subCategories as $subcategory) {

            SubCategory::create([
                'category_id' => $freshMeals->id,
                'name' => $subcategory,
                'slug' => Str::slug($subcategory),
                'status' => 1,
            ]);
        }
    }
}
