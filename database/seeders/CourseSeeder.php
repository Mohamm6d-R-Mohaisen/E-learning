<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseTranslation;
use App\Models\PaymentWay;
use App\Models\PaymentWayTranslation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $courses = [
            [
                'id' => 1,
                'course_id' => 1,
                'image' => '/frontend/assets/images/course 1.png',
                'slug' => 'arabic',
                'duration' => 1.5,
                'price' => 500,
                'status' => 1,
                'category_id' => 1,
                'instructor_id' => 1,
                'name_ar' => 'الأدب العربي',
                'name_en' => 'Al Adab Al Araby',
                'description_ar' => 'لوريم اسبازوم',
                'description_en' => 'Loream ispazom',
                'course_result_desc_ar' => 'لوريم اسبازوم',
                'course_result_desc_en' => 'Loream ispazom',
            ],
            [
                'id' => 2,
                'course_id' => 2,
                'slug' => 'math',
                'duration' => 2.6,
                'price' => 200,
                'image' => '/frontend/assets/images/course 2.png',
                'status' => 1,
                'category_id' => 2,
                'instructor_id' => 2,
                'name_ar' => 'معادلات تفاضلية',
                'name_en' => 'Moadalat Tafadolya',
                'description_ar' => 'لوريم اسبازوم',
                'description_en' => 'Loream ispazom',
                'course_result_desc_ar' => 'لوريم اسبازوم',
                'course_result_desc_en' => 'Loream ispazom',
            ],
            [
                'id' => 3,
                'course_id' => 3,
                'slug' => 'physics',
                'duration' => 5,
                'price' => 600,
                'image' => '/frontend/assets/images/course 3.png',
                'status' => 2,
                'category_id' => 3,
                'instructor_id' => 3,
                'name_ar' => 'الفيزياء الكمية',
                'name_en' => 'Al Physia Al Kamya',
                'description_ar' => 'لوريم اسبازوم',
                'description_en' => 'Loream ispazom',
                'course_result_desc_ar' => 'لوريم اسبازوم',
                'course_result_desc_en' => 'Loream ispazom',
            ],
        ];

        foreach ($courses as $course) {
            $this->seedCourse($course);
        }
    }

    public static function seedCourse($course) 
    {
        foreach (['ar','en'] as $key) {
            $new_course = Course::firstOrCreate([
                'id' => $course['id'],
                'slug' => $course['slug'],
                'duration' => $course['duration'],
                'price' => $course['price'],
                'image' => $course['image'],
                'category_id' => $course['category_id'],
                'instructor_id' => $course['instructor_id'],
                'status' => $course['status']
            ]);
            CourseTranslation::firstOrCreate([
                'course_id' => $new_course->id,
                'name' => $course['name_' . $key],
                'description' => $course['description_' . $key],
                'course_result_desc' => $course['course_result_desc_' . $key],
                'locale' => $key,
            ]);
        }
        return true;
    }
}
