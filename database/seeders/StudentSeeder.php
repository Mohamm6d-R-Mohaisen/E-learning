<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $student = Student::create([
            'first_name' => 'Ahmed',
            'last_name' => 'Akram',
            'date_of_birth' => Carbon::now(),
            'email' => 'student@gmail.com',
            'phone_code' => '1',
            'phone' => '123456789',
            'password' => bcrypt('123456789')
        ]);
 
        // assign permissions to student role
        $student_role = Role::where('name', 'student')->where('guard_name', 'student')->first();
        $permissions = Permission::where('guard_name', 'student')->pluck('id','id');
        $student_role->syncPermissions($permissions);

        // assign role to the student user
        $student->assignRole([$student_role->name]);
    }
}
