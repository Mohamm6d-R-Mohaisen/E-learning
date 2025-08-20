<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseTranslation;
use App\Models\Lesson;
use App\Models\LessonTranslation;
use App\Models\PaymentWay;
use App\Models\PaymentWayTranslation;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lessons = [
            [
                'id' => 1,
                'lesson_id' => 1,
                'slug' => 'first-lesson',
                'position' => 1,
                'video' => '877473729',
                'is_free' => 1,
                'chapter' => 1,
                'course_id' => 1,
                'name_ar' => 'الدرس الأول',
                'name_en' => 'First Lesson',
            ],
            [
                'id' => 2,
                'lesson_id' => 2,
                'slug' => 'second-lesson',
                'position' => 2,
                'video' => '852794606',
                'is_free' => 1,
                'chapter' => 1,
                'course_id' => 1,
                'name_ar' => 'الدرس الثاني',
                'name_en' => 'Second Lesson',
            ],
            [
                'id' => 3,
                'lesson_id' => 3,
                'slug' => 'third-lesson',
                'position' => 3,
                'video' => '852794606',
                'is_free' => 0,
                'chapter' => 2,
                'course_id' => 1,
                'name_ar' => 'الدرس الثالث',
                'name_en' => 'Third Lesson',
            ],
            [
                'id' => 4,
                'lesson_id' => 4,
                'slug' => 'fourth-lesson',
                'position' => 4,
                'video' => '852794606',
                'is_free' => 0,
                'chapter' => 2,
                'course_id' => 1,
                'name_ar' => 'الدرس الرابع',
                'name_en' => 'Fourth Lesson',
            ],
            [
                'id' => 5,
                'lesson_id' => 5,
                'slug' => 'fifth-lesson',
                'position' => 5,
                'video' => '852794606',
                'is_free' => 0,
                'chapter' => 3,
                'course_id' => 1,
                'name_ar' => 'الدرس الخامس',
                'name_en' => 'Fifth Lesson',
            ],
            [
                'id' => 6,
                'lesson_id' => 6,
                'slug' => 'first-lesson',
                'position' => 6,
                'video' => '852794606',
                'is_free' => 1,
                'chapter' => 1,
                'course_id' => 2,
                'name_ar' => 'الدرس الأول',
                'name_en' => 'First Lesson',
            ],
            [
                'id' => 7,
                'lesson_id' => 7,
                'slug' => 'second-lesson',
                'position' => 7,
                'video' => '852794606',
                'is_free' => 1,
                'chapter' => 1,
                'course_id' => 2,
                'name_ar' => 'الدرس الثاني',
                'name_en' => 'First Lesson',
            ],
        ];

        foreach ($lessons as $lesson) {
            $this->seedCourse($lesson);
        }
    }

    public static function seedCourse($lesson) 
    {
        foreach (['ar','en'] as $key) {
            $new_lesson = Lesson::firstOrCreate([
                'id' => $lesson['id'],
                'slug' => $lesson['slug'],
                'position' => $lesson['position'],
                'video' => $lesson['video'],
                'is_free' => $lesson['is_free'],
                'course_id' => $lesson['course_id'],
                'chapter' => $lesson['chapter']
            ]);
            LessonTranslation::firstOrCreate([
                'lesson_id' => $new_lesson->id,
                'name' => $lesson['name_' . $key],
                'locale' => $key,
            ]);
        }
        return true;
    }
}
