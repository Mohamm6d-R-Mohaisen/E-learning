<?php

namespace Database\Seeders;

use Database\Seeders\PermissionSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PermissionSeeder::class);
         $this->call(RoleSeeder::class);
        // $this->call(CategoySeeder::class);
        $this->call(AdminSeeder::class);
         $this->call(InstructorSeeder::class);
         $this->call(StudentSeeder::class);
         $this->call(CourseSeeder::class);
         $this->call(LessonSeeder::class);
        // $this->call(PaymentWaySeeder::class);
        // $this->call(GuestQuestionSeeder::class);
        // $this->call(SliderSeeder::class);
        // $this->call(PageSeeder::class);
        // $this->call(SubscriptionSeeder::class);
    }
}
