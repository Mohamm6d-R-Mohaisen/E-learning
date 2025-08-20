<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryTranslation;
use App\Models\PaymentWay;
use App\Models\PaymentWayTranslation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CategoySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'id' => 1,
                'category_id' => 1,
                'div_color' => '#bfd131',
                'slug' => 'arabic',
                'status' => 1,
                'name_ar' => 'اللغة العربية',
                'name_en' => 'Arabic',
                'description_ar' => 'لوريم اسبازوم',
                'description_en' => 'Loream ispazom',
            ],
            [
                'id' => 2,
                'category_id' => 2,
                'div_color' => '#fbc407',
                'slug' => 'math',
                'status' => 1,
                'name_ar' => 'الرياضيات',
                'name_en' => 'Math',
                'description_ar' => 'لوريم اسبازوم',
                'description_en' => 'Loream ispazom',
            ],
            [
                'id' => 3,
                'category_id' => 3,
                'div_color' => '#833a8d',
                'slug' => 'physics',
                'status' => 1,
                'name_ar' => 'الفيزياء',
                'name_en' => 'Physics',
                'description_ar' => 'لوريم اسبازوم',
                'description_en' => 'Loream ispazom',
            ],
        ];

        foreach ($categories as $category) {
            $this->seedCategory($category);
        }
    }

    public static function seedCategory($category) 
    {
        foreach (['ar','en'] as $key) {
            $new_category = Category::firstOrCreate([
                'id' => $category['id'],
                'div_color' => $category['div_color'],
                'slug' => $category['slug'],
                'status' => $category['status']
            ]);
            CategoryTranslation::firstOrCreate([
                'category_id' => $new_category->id,
                'name' => $category['name_' . $key],
                'description' => $category['description_' . $key],
                'locale' => $key,
            ]);
        }
        return true;
    }
}
