<?php

namespace Database\Seeders;

use App\Models\GuestQuestion;
use App\Models\GuestQuestionTranslation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class GuestQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $guest_questions = [
            [
                'id' => 1,
                'guest_question_id' => 1,
                'question_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'question_en' => 'Worlds of technical solution to realize your vision.',
                'answer_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'answer_en' => 'Worlds of technical solution to realize your vision.',
            ],
            [
                'id' => 2,
                'guest_question_id' =>2,
                'question_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'question_en' => 'Worlds of technical solution to realize your vision.',
                'answer_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'answer_en' => 'Worlds of technical solution to realize your vision.',
            ],
            [
                'id' => 3,
                'guest_question_id' => 3,
                'question_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'question_en' => 'Worlds of technical solution to realize your vision.',
                'answer_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'answer_en' => 'Worlds of technical solution to realize your vision.',
            ],
            [
                'id' => 4,
                'guest_question_id' => 4,
                'question_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'question_en' => 'Worlds of technical solution to realize your vision.',
                'answer_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'answer_en' => 'Worlds of technical solution to realize your vision.',
            ],
            [
                'id' => 5,
                'guest_question_id' => 5,
                'question_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'question_en' => 'Worlds of technical solution to realize your vision.',
                'answer_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'answer_en' => 'Worlds of technical solution to realize your vision.',
            ],
            [
                'id' => 6,
                'guest_question_id' => 6,
                'question_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'question_en' => 'Worlds of technical solution to realize your vision.',
                'answer_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'answer_en' => 'Worlds of technical solution to realize your vision.',
            ],
            [
                'id' => 7,
                'guest_question_id' => 7,
                'question_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'question_en' => 'Worlds of technical solution to realize your vision.',
                'answer_ar' => 'اسبازوم لوريم اسبازوم لوريم اسبازوم لوريم لوريم',
                'answer_en' => 'Worlds of technical solution to realize your vision.',
            ],
        ];

        foreach ($guest_questions as $guest_question) {
            $this->seedGuestQuestion($guest_question);
        }
    }

    public static function seedGuestQuestion($guest_question) 
    {
        foreach (['ar','en'] as $key) {
            $new_guest_question = GuestQuestion::firstOrCreate([
                'id' => $guest_question['id'],
            ]);
            GuestQuestionTranslation::firstOrCreate([
                'guest_question_id' => $new_guest_question->id,
                'question' => $guest_question['question_' . $key],
                'answer' => $guest_question['answer_' . $key],
                'locale' => $key,
            ]);
        }
        return true;
    }
}

