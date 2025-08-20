<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pages = [
            [
                'id' => 1,
                'name' => 'السياسات والخصوصية',
                'slug' => 'privacy_policy',
                'content' => 'رحلتك ل A+ تبدأ من هنا !',
            ],
            [
                'id' => 2,
                'name' => 'سياسات الموقع',
                'slug' => 'privacy_policy2',
                'content' => 'رحلتك ل A+ تبدأ من هنا !',
            ],
        ];

        foreach ($pages as $page) {
            Page::firstOrCreate([
                'id' => $page['id'],
                'slug' => $page['slug'],
                'name' => $page['name'],
                'content' => $page['content'],
            ]);
        }
    }
}
