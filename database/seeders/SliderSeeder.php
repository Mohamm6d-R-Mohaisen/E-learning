<?php

namespace Database\Seeders;

use App\Models\Slider;
use App\Models\SliderTranslation;
use App\Models\PaymentWay;
use App\Models\PaymentWayTranslation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sliders = [
            [
                'id' => 1,
                'slider_id' => 1,
                'first_text_ar' => 'رحلتك ل A+ تبدأ من هنا !',
                'first_text_en' => 'Al Adab Al Araby',
                'second_text_ar' => 'استمتع بتجربة تعليمية فريدة وممتعة من نخبة من المعلمين حول المملكة بأحدث تقنيات العالم',
                'second_text_en' => 'Al Adab Al Araby',
            ],
        ];

        foreach ($sliders as $slider) {
            $this->seedSlider($slider);
        }
    }

    public static function seedSlider($slider) 
    {
        foreach (['ar','en'] as $key) {
            $new_slider = Slider::firstOrCreate([
                'id' => $slider['id'],
            ]);
            SliderTranslation::firstOrCreate([
                'slider_id' => $new_slider->id,
                'first_text' => $slider['first_text_' . $key],
                'second_text' => $slider['second_text_' . $key],
                'locale' => $key,
            ]);
        }
        return true;
    }
}
