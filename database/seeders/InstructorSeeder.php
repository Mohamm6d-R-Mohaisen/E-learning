<?php

namespace Database\Seeders;

use App\Models\Instructor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class InstructorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // assign permissions to instructor role
        $instructor_role = Role::where('name', 'instructor')->where('guard_name', 'instructor')->first();
        $permissions = Permission::where('guard_name', 'instructor')->pluck('id','id');
        $instructor_role->syncPermissions($permissions);


        $instructor_1 = Instructor::create([
            'name' => 'Mr. Maher Jomaa',
            'email' => 'instructor@gmail.com',
            'category_id' => 1,
            'username' => 'maher-joma',
            'description_ar' => 'معلم منذ 15 سنة في مجال التدريس والتعليم عن بعد',
            'description_en' => 'Instructor for 15 years in teaching field',
            'image' => '/frontend/assets/images/instructor 1.png',
            'password' => bcrypt('123456789')
        ]);
 
        $instructor_2 = Instructor::create([
            'name' => 'Mr. Ahmed Samy',
            'email' => 'instructor2@gmail.com',
            'category_id' => 2,
            'username' => 'ahmed-samy',
            'description_ar' => 'معلم منذ 15 سنة في مجال التدريس والتعليم عن بعد',
            'description_en' => 'Instructor for 15 years in teaching field',
            'image' => '/frontend/assets/images/instructor 2.png',
            'password' => bcrypt('123456789')
        ]);

        $instructor_3 = Instructor::create([
            'name' => 'Mr. Raed Faroq',
            'email' => 'instructor3@gmail.com',
            'category_id' => 3,
            'username' => 'raed-faroq',
            'description_ar' => 'معلم منذ 15 سنة في مجال التدريس والتعليم عن بعد',
            'description_en' => 'Instructor for 15 years in teaching field',
            'image' => '/frontend/assets/images/instructor 3.png',
            'password' => bcrypt('123456789')
        ]);

        // assign role to the instructor user
        $instructor_1->assignRole([$instructor_role->name]);
        $instructor_2->assignRole([$instructor_role->name]);
        $instructor_3->assignRole([$instructor_role->name]);
    }
}
